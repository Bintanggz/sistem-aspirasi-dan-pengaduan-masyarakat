<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'description',
        'location',
        'image_path',
        'status',
        'assigned_to',
        'verified_by',
        'verified_at',
        'action_notes',
        'completion_proof_image',
    ];

    protected $casts = [
        'verified_at' => 'datetime',
    ];

    /**
     * Relasi ke User (Masyarakat yang submit)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi ke Category
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relasi ke User (Petugas yang ditugaskan)
     */
    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /**
     * Relasi ke User (Admin yang verifikasi)
     */
    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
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
        return $this->hasMany(ReportStatusLog::class);
    }

    /**
     * Scope untuk filter berdasarkan status
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Get status dalam bahasa Indonesia
     */
    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'submitted' => 'Diajukan',
            'verified' => 'Terverifikasi',
            'in_process' => 'Sedang Diproses',
            'completed' => 'Selesai',
            default => $this->status,
        };
    }
}
