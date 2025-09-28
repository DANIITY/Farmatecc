<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paciente extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'ApPat',
        'ApMat',
        'tele',
        'email',
        'password',
        'idusr',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'idusr');
    }
}
