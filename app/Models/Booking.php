<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'user_id',
        'created_by',
        'role_input',
        'nama_admin_input',
        'nomor_pendaftaran',
        'instansi',
        'kategori',
        'jumlah',
        'jumlah_dijadwalkan',
        'jumlah_dialihkan',
        'tanggal',
        'jam',
        'cluster',
        'hari',
        'layanan',
        'layanan_awal',
        'whatsapp',
        'sesi',
        'tontonan',
        'surat',
        'catatan',
        'catatan_admin',
        'alasan',
        'status',
        'locked_by',
        'locked_at',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function inputAdmin()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function lockedBy()
    {
        return $this->belongsTo(User::class, 'locked_by');
    }
}
