<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProgramPage extends Model
{
    use HasFactory;

    protected $table = 'program_pages';
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;
    protected $fillable = [
        'meta_title',
        'meta_description',
        'meta_keywords',
    ];
}
