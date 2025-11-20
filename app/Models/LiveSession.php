<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LiveSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'host_id',
        'asset_id',
        'scheduled_start',
        'scheduled_end',
        'host_reported_gmv',
        'screenshot_path',
        'gemini_raw_response',
        'status',
    ];

    protected $casts = [
        'scheduled_start' => 'datetime',
        'scheduled_end' => 'datetime',
        'host_reported_gmv' => 'decimal:2',
    ];

    // Relasi ke User (Host)
    public function host()
    {
        return $this->belongsTo(User::class, 'host_id');
    }

    // Relasi ke Asset (Akun TikTok)
    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }
}