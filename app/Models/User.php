<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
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
        ];
    }

    /**
     * Relasi ke Role
     */
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Cek apakah user adalah Masyarakat
     */
    public function isMasyarakat()
    {
        return $this->role && $this->role->name === 'Masyarakat';
    }

    /**
     * Cek apakah user adalah Admin Diskominfo
     */
    public function isAdmin()
    {
        return $this->role && $this->role->name === 'Admin Diskominfo';
    }

    /**
     * Cek apakah user adalah Petugas
     */
    public function isPetugas()
    {
        return $this->role && $this->role->name === 'Petugas';
    }

    /**
     * Cek apakah user adalah Kepala
     */
    public function isKepala()
    {
        return $this->role && $this->role->name === 'Kepala';
    }

    /**
     * Relasi ke Report yang di-submit oleh user (Masyarakat)
     */
    public function reports()
    {
        return $this->hasMany(Report::class, 'user_id');
    }

    /**
     * Relasi ke Report yang ditugaskan ke user (Petugas)
     */
    public function assignedReports()
    {
        return $this->hasMany(Report::class, 'assigned_to');
    }

    /**
     * Relasi ke Report yang di-verifikasi oleh user (Admin)
     */
    public function verifiedReports()
    {
        return $this->hasMany(Report::class, 'verified_by');
    }

    /**
     * Relasi ke Response
     */
    public function responses()
    {
        return $this->hasMany(Response::class);
    }

    /**
     * Relasi ke ReportStatusLog
     */
    public function statusLogs()
    {
        return $this->hasMany(ReportStatusLog::class, 'changed_by');
    }
}
