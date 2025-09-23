<?php

namespace App\Models;



use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;


use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable;




    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
        'phone',

        'address',
    ];


    
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',


            'is_active' => 'boolean',
        ];
    }

    // علاقات النموذج
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    // دوال مساعدة
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }
    

    
    public function isActive(): bool
    {
        return $this->is_active === true;
    }


 

  

 

 
  

    /**
     * إرسال إشعار تأكيد البريد الإلكتروني المخصص
     */
    public function sendEmailVerificationNotification()
    {
        $this->notify(new \App\Notifications\CustomVerifyEmail);
    }

}