<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Absen extends Model
{
    use HasFactory;

    protected $table = 'absens';

    protected $fillable = [
        'user_id',
        'foto',
        'waktu',
        'doorprize',
        'ambil',
        'uuid',
        'qr_path'
    ];

    protected $casts = [
        'ambil' => 'boolean',
        'waktu' => 'datetime',
    ];

    // Relasi ke user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Scope: hanya absen yang belum ambil hadiah
    public function scopeBelumAmbil($query)
    {
        return $query->where('ambil', false);
    }

    // Scope: absen hari ini
    public function scopeHariIni($query)
    {
        return $query->whereDate('waktu', now()->toDateString());
    }
}
