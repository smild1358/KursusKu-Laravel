<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'status',
        'phone',
        'position',
        'institution',
        'address',
        'last_login_at',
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
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Mengecek apakah akun pengguna memiliki peran (role) Admin.
     */
    public function isAdmin(): bool
    {
        return strtolower(trim((string) $this->role)) === 'admin';
    }

    /**
     * Mengecek apakah akun pengguna memiliki peran (role) Operator.
     */
    public function isOperator(): bool
    {
        return strtolower(trim((string) $this->role)) === 'operator';
    }

    /**
     * Mengecek apakah akun pengguna termasuk staf internal (Admin atau Operator).
     */
    public function isStaff(): bool
    {
        return $this->isAdmin() || $this->isOperator();
    }

    /**
     * Mengecek apakah akun pengguna merupakan pengguna umum (selain Admin & Operator).
     */
    public function isGeneral(): bool
    {
        return ! $this->isStaff();
    }

    /**
     * Mengecek apakah status akun pengguna sedang aktif.
     */
    public function isActive(): bool
    {
        return in_array(strtolower(trim((string) $this->status)), ['aktif', 'active'], true);
    }

    /**
     * Mengembalikan label peran yang rapi untuk kebutuhan tampilan UI.
     */
    public function roleLabel(): string
    {
        if ($this->isAdmin()) {
            return 'Administrator';
        }

        if ($this->isOperator()) {
            return 'Operator';
        }

        $cleanRole = trim((string) $this->role);

        return $cleanRole !== '' ? ucfirst(strtolower($cleanRole)) : 'Umum';
    }

    /**
     * Mengembalikan kelas utility warna badge peran yang serasi dengan tema Teal/Slate KursusKu.
     */
    public function roleBadgeClasses(): string
    {
        if ($this->isAdmin()) {
            return 'bg-teal-900 text-teal-100 border border-teal-700';
        }

        if ($this->isOperator()) {
            return 'bg-teal-50 text-teal-800 border border-teal-200';
        }

        return 'bg-slate-100 text-slate-700 border border-slate-200';
    }
}