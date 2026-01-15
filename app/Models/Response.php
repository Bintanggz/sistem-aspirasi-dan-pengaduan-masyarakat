<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Response extends Model
{
    protected $fillable = [
        'report_id',
        'user_id',
        'message',
    ];

    /**
     * Relasi ke Report
     */
    public function report()
    {
        return $this->belongsTo(Report::class);
    }

    /**
     * Relasi ke User (Admin atau Petugas yang merespons)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
