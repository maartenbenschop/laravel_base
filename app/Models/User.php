<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustAuthenticate;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /**
     * @use HasFactory<User>
     */
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'two_factor_email_code',
        'two_factor_email_expires_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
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
            'two_factor_email_expires_at' => 'datetime',
        ];
    }

    /**
     * Check if the user has completed 2FA.
     */
    public function hasCompletedTwoFactor(): bool
    {
        return ! is_null($this->two_factor_email_code) && 
               $this->two_factor_email_expires_at && 
               $this->two_factor_email_expires_at->isFuture();
    }
}
