<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class PageVisit extends Model
{
    use HasUuids;
    protected $table = 'page_visits';
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;
    protected $fillable = ['page', 'ip_address', 'user_agent'];
}
