<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Permission;
use App\Models\User;

class Role extends Model
{
    protected $fillable = ['name'];

    // RELASI KE USER
    public function users()
    {
        return $this->hasMany(User::class);
    }

    // 🔥 TAMBAHKAN NAMA TABEL PIVOT
    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'role_permission');
    }
}