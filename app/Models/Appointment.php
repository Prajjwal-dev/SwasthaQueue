<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'patient_id', 'doctor_id', 'department_id',
        'appointment_date', 'appointment_time',
        'queue_number', 'checkin_token', 'status', 'checked_in_at',
        'serving_started_at', 'serving_ended_at', 'notes'
    ];

    protected $casts = [
        'appointment_date' => 'date',
        'checked_in_at' => 'datetime',
        'serving_started_at' => 'datetime',
        'serving_ended_at' => 'datetime',
    ];

    public function patient()
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function queuePrediction()
    {
        return $this->hasOne(QueuePrediction::class);
    }
}
