<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class User extends Authenticatable
{
    protected $table = 'users';
    protected $primaryKey = 'kode_user';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;
    /**
     * The attributes that are mass assignable.
     *
     * 
     */
    protected $fillable = [
        'kode_user',
        'nama_user',
        'email_user',
        'pass_user',
        'level_user'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * 
     */
    protected $hidden = [
        'pass_user',
    ];
    public function getAuthPassword(){
        return  $this->pass_user;
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
   
}

