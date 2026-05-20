<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Role;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $primaryKey = 'id_user';
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nama',
        'email',
        'password',
        'no_hp',
        'lokasi',
        'status_akun',
        'foto_ktm',
        'id_penjual',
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

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function getSellerId(): int
    {
        return $this->id_penjual ?: $this->id_user;
    }

    public function roles()
    {
        return $this->belongsToMany(
            Role::class,
            'user_roles',
            'id_user',
            'id_role'
        );
    }

    public function getPrimaryRole(): ?string
    {
        return $this->roles->first()?->nama_role;
    }

    public function isAdmin(): bool
    {
        return $this->roles->contains('nama_role', 'admin');
    }

    public function isPenjual(): bool
    {
        return $this->roles->contains('nama_role', 'penjual');
    }
}