<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class staff extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = "staff";
    protected $primaryKey = "nik";
    protected $guard = "staff";

    protected $fillable = [
        'nik',
        'departemen_id',
        'nama_lengkap',
        'jabatan',
        'telepon',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function departemen()
    {
        return $this->belongsTo(Departemen::class);
    }
}
