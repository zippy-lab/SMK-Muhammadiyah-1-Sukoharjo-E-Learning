<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'course_id',
        'nama_siswa',
        'judul_pembelajaran',
        'tanggal_mulai',
        'tanggal_selesai',
        'kode_sertifikat',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
