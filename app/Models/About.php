<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class About extends Model
{
    use HasFactory;

    protected $table = 'abouts';
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'meta_title',
        'meta_description',
        'meta_keywords',
        'thumbnail',
        'link',
        'description',
        'visi',
        'misi',
        'sejarah',
        'images',
        'file',
        'avatar_kepala_gembala',
        'name_kepala_gembala',
        'kepala_divisi',
    ];

    protected $casts = [
        'images' => 'array',
        'kepala_divisi' => 'array',

        // 'visi_misi' => 'array',
        // 'sejarah' => 'array',
        // 'struktur_organisasi' => 'array',
    ];
}
