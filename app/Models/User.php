<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $table = 'users';

    protected $primaryKey = 'id';

    protected $fillable = ['nama', 'name', 'email', 'password', 'role'];

    protected $hidden = ['password'];

    public function getNameAttribute()
    {
        return $this->attributes['nama'] ?? $this->attributes['name'] ?? '';
    }

    

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isKasir(): bool
    {
        return $this->role === 'kasir';
    }

    public function pembelian()
    {
        return $this->hasMany(Pembelian::class);
    }

    public function penjualan()
    {
        return $this->hasMany(Penjualan::class);
    }

    public function konversi()
    {
        return $this->hasMany(Konversi::class);
    }

    public function sesiPerhitunganAhp()
    {
        return $this->hasMany(SesiPerhitunganAhp::class);
    }

    public function stokOpname()
    {
        return $this->hasMany(StokOpname::class);
    }
}
