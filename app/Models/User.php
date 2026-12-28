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
            'two_factor_verified' => 'boolean',
        ];
    }

    /**
     * Check if the user has completed 2FA.
     */
    public function hasCompletedTwoFactor(): bool
    {
        return $this->two_factor_verified;
    }

    /**
     * Generate a new 2FA code and send it to the user.
     */
    public function generateTwoFactorCode(): void
    {
        $code = (string) rand(100000, 999999);
        $this->forceFill([
            'two_factor_email_code' => $code,
            'two_factor_email_expires_at' => now()->addMinutes(10),
            'two_factor_verified' => false,
        ])->save();

        // For now, we log it to the Laravel log for development purposes.
        // In a production environment, you would use Mail::to($this->email)->send(new TwoFactorCodeMail($code));
        \Log::info("2FA Code for {$this->email}: {$code}");
    }
}
