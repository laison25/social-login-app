<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Các field được phép insert/update
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'student_id',
        'avatar',
        'provider',
        'provider_id',
    ];

    /**
     * Ẩn khi trả JSON
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Cast kiểu dữ liệu
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
}