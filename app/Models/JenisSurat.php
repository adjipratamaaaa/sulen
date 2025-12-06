<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisSurat extends Model
{
    use HasFactory;

    protected $table = 'jenis_surat';
    protected $fillable = ['nama', 'template', 'form_fields', 'aktif'];

    protected $casts = [
        'form_fields' => 'array', // Ini akan auto decode JSON
        'aktif' => 'boolean'
    ];

    // Relationship dengan surat
    public function surat()
    {
        return $this->hasMany(Surat::class);
    }

    // Scope untuk jenis surat aktif
    public function scopeAktif($query)
    {
        return $query->where('aktif', true);
    }

    // Accessor untuk memastikan form_fields adalah array
    public function getFormFieldsAttribute($value)
    {
        if (is_string($value)) {
            return json_decode($value, true);
        }
        return $value;
    }
}