<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements FilamentUser, MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, SoftDeletes, HasUuids;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $table = 'users';
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'name',
        'email',
        'password',
        'email',
        'email_verified_at',
        'is_admin'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
        ];
    }

    public function canAccessPanel(Panel $panel): bool
    {
        if ($panel->getId() === 'admin') {
            return $this->isAdmin();
        }
        return true;
    }

    public function isAdmin(): bool
    {
        return (bool) $this->is_admin;
    }

    public function officers()
    {
        return $this->belongsToMany(Officer::class, 'has_officers', 'user_id', 'officer_id');
    }

    public function groups()
    {
        return $this->belongsToMany(Group::class, 'has_groups', 'user_id', 'group_id');
    }

    public function leadedGroups()
    {
        return $this->hasMany(Group::class, 'user_id');
    }

    public function jemaat()
    {
        return $this->hasOne(Jemaat::class);
    }

    public function officer_service_assigments()
    {
        return $this->hasMany(OfficerServiceAssigment::class);
    }

    public function wedding()
    {
        return $this->hasOne(Wedding::class);
    }

    public function baptism()
    {
        return $this->hasOne(Baptism::class);
    }

    public function csr()
    {
        return $this->hasOne(Csr::class);
    }

    public function bcm()
    {
        return $this->hasOne(Bcm::class);
    }

    public function kaderisasi()
    {
        return $this->hasOne(Kaderisasi::class);
    }

    public function donations()
    {
        return $this->hasMany(Donation::class);
    }
}
