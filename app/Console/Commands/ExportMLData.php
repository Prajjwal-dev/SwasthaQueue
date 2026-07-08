<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ExportMLData extends Command
{
    protected $signature   = 'export:ml-data';
    protected $description = 'Export appointment data for ML training';

    public function handle()
    {
        $this->info('📊 Exporting ML training data...');

        $rows = DB::select("
            SELECT
                a.id,
                HOUR(a.appointment_time)        AS hour,
                MINUTE(a.appointment_time)      AS minute,
                DAYOFWEEK(a.appointment_date)   AS day_of_week_num,
                DAYNAME(a.appointment_date)     AS day_of_week,
                MONTH(a.appointment_date)       AS month,
                a.doctor_id,
                a.department_id,
                a.queue_number,
                a.status,
                qp.estimated_wait_minutes,
                qp.queue_position,
                qp.crowd_level,
                qp.confidence_score,
                qp.department_load_percent,
                CASE qp.crowd_level
                    WHEN 'Low'    THEN 0
                    WHEN 'Medium' THEN 1
                    WHEN 'High'   THEN 2
                    ELSE 1
                END AS crowd_level_num,
                CASE DAYNAME(a.appointment_date)
                    WHEN 'Sunday'    THEN 1
                    WHEN 'Monday'    THEN 1
                    ELSE 0
                END AS is_busy_day,
                CASE
                    WHEN HOUR(a.appointment_time) IN (10,11,14,15) THEN 1
                    ELSE 0
                END AS is_peak_hour
            FROM appointments a
            JOIN queue_predictions qp ON qp.appointment_id = a.id
            WHERE a.status = 'completed'
            ORDER BY a.appointment_date, a.appointment_time
        ");

        if (empty($rows)) {
            $this->error('No completed appointments found.');
            return;
        }

        // Write CSV
        $path = storage_path('app/ml_training_data.csv');
        $file = fopen($path, 'w');

        // Headers
        fputcsv($file, array_keys((array) $rows[0]));

        // Rows
        foreach ($rows as $row) {
            fputcsv($file, (array) $row);
        }

        fclose($file);

        $this->info("✅ Exported " . count($rows) . " rows");
        $this->info("📁 File: " . $path);
        $this->info("");
        $this->info("Next steps:");
        $this->info("  1. Copy file to your Python ml/ folder");
        $this->info("  2. Run: python train.py");
    }
}