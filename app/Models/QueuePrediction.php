<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QueuePrediction extends Model
{
    protected $fillable = [
        'appointment_id',
        'estimated_wait_minutes',
        'queue_position',
        'crowd_level',
        'suggested_slot',
        'suggested_reason',
        'ai_insight',
        'ai_recommendation',
        'confidence_score',
        'risk_factors',
        'department_load_percent',
    ];

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }
}