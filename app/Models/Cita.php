<?php

namespace App\Models;

use App\Http\Controllers\MediReceController;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Cita extends Model
{
    use HasFactory;
    protected $table = 'citas';

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'id_paciente');
    }

    public function consultorio()
    {
        return $this->belongsTo(Consultorio::class, 'id_con');
    }

    public function especialidad()
    {
        return $this->belongsTo(Especialidad::class, 'id_espe');
    }

    // Si hay una relación con Doctor
    public function doctor()
    {
        return $this->belongsTo(Doctor::class, 'id_doc');
    }

    public function medicamento()
    {
        return $this->belongsTo(Medicamento::class, 'id_med');
    }
    public function medirece()
    {
        return $this->belongsTo(MediRece::class, 'id_medrece');
    }
    
    protected $fillable = [
        'id_espe', // Nombre del campo según tu estructura
        'fech', // Nombre del campo según tu estructura
        'id_paciente',
        'id_doc',
        'id_con',
        'comentario',
    ];
 

}
