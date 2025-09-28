<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class citasAcep extends Model
{
    use HasFactory;
    protected $table = 'citas_acep';
    public function doctor()
    {
        return $this->belongsTo(Doctor::class, 'id_doc');
    }
    public function especialidad()
    {
        return $this->belongsTo(Especialidad::class, 'id_espe');
    }
    public function cita()
    {
        return $this->belongsTo(Cita::class, 'id_cita');
    }
}
