<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SettingApp extends Model
{
    use HasFactory;

    protected $table = 'setting_apps';
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'site_name',
        'site_title',
        'site_description',
        'site_keywords',
        'site_logo',
        'site_favicon',
        'address',
        'gmap_url',
        'map_embed_code',
        'facebook_url',
        'tiktok_url',
        'instagram_url',
        'youtube_url',
        'phones',
        'emails',
    ];

    protected function casts(): array
    {
        return [
            'phones' => 'array',
            'emails' => 'array',
            'site_keywords' => 'array',
        ];
    }
}
