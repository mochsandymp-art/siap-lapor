<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\User;
use App\Models\Notification;

class Pengaduan extends Model
{
    protected $fillable = [
        'user_id',
        'judul',
        'kategori',
        'isi',
        'lokasi',
        'foto',
        'status',
    ];

    // Relasi pengaduan dengan masyarakat
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi pengaduan dengan notifikasi
    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }
}
