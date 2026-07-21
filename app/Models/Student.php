<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Student extends Authenticatable
{

    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'student';

    protected $fillable =[
    'name',
    'email',
    'password',
    'phone',
    'language'
    ];

    protected $hidden = [
    'password',
    'remember_token'
    ];
}
