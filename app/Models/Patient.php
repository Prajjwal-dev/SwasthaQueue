<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

class Patient extends Model
{
  protected $fillable = [
    'user_id', 'date_of_birth', 'gender', 'address', 'blood_group'
  ];

  public function user() {
    return $this->belongsTo(User::class);
  }

  public function appointments() {
    return $this->hasMany(Appointment::class);
  }
} 
