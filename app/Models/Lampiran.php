<?php
// app/Models/Lampiran.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lampiran extends Model
{
    protected $table = 'lampiran';

    protected $fillable = ['pengaduan_id', 'nama_asli', 'path_file', 'tipe_mime', 'ukuran'];

    public function pengaduan()
    {
        return $this->belongsTo(Pengaduan::class);
    }

    public function isImage(): bool
    {
        return str_starts_with($this->tipe_mime, 'image/');
    }

    public function ukuranFormat(): string
    {
        $mb = $this->ukuran / 1048576;
        return $mb >= 1 ? number_format($mb, 1) . ' MB' : number_format($this->ukuran / 1024) . ' KB';
    }
}

/*
 * Tambahkan di model Pengaduan (app/Models/Pengaduan.php):
 *
 * public function lampiran()
 * {
 *     return $this->hasMany(Lampiran::class);
 * }
 */
