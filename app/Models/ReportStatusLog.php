<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReportStatusLog extends Model
{
    protected $fillable = [
        'report_id',
        'status',
        'changed_by',
        'notes',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relasi ke Report
     */
    public function report()
    {
        return $this->belongsTo(Report::class);
    }

    /**
     * Relasi ke User (yang mengubah status)
     */
    public function changedBy()
    {
        return $this->belongsTo(User::class, 'changed_by');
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
