<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
  use Notifiable;

  protected $fillable = [
    'name', 'email', 'phone', 'password', 'role', 'is_active'
  ];

  protected $hidden = ['password', 'remember_token'];

  protected $casts = [
    'is_active' => 'boolean',
  ];

  public function patient() {
    return $this -> hasOne(Patient::class);
  }

  public function appointments() {
    return $this->hasMany(Appointment::class, 'patient_id');
  }

  public function isPatient() {return $this-> role === 'patient';}
  public function isDoctor() {return $this-> role === 'doctor';}
  public function isAdmin() {return $this-> role === 'admin';} 
}
