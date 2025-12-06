<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Surat extends Model
{
    use HasFactory;

    protected $table = 'surat';
    protected $fillable = [
        'warga_id',
        'jenis_surat_id',
        'data_form',
        'status',
        'catatan_admin',
        'nomor_surat',
        'tanggal_surat',
        'file_path'
    ];

    protected $casts = [
        'data_form' => 'array', // Auto decode JSON
        'tanggal_surat' => 'date'
    ];

    // Relationship dengan user (warga)
    public function warga()
    {
        return $this->belongsTo(User::class, 'warga_id');
    }

    // Relationship dengan jenis surat
    public function jenisSurat()
    {
        return $this->belongsTo(JenisSurat::class);
    }

    // Scope untuk status
    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    // Accessor untuk memastikan data_form adalah array
    public function getDataFormAttribute($value)
    {
        if (is_string($value)) {
            return json_decode($value, true);
        }
        return $value;
    }
}