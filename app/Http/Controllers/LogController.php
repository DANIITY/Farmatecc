<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Cita;

class LogController extends Controller
{
    public function store(Request $request)
    {
        $message = $request->input('message');
        $citaData = $request->input('cita');

        if ($message) {
            Log::info($message);
        }

        if ($citaData) {
            // Crear la cita en la base de datos
            $cita = Cita::create($citaData);
            
            // Obtener el nombre del paciente del campo comentario
            $pacienteNombre = $cita->comentario ?? 'Desconocido';

            // Crear el mensaje de log
            $logMessage = 'Cita guardada: ' . json_encode($cita) . ', Paciente: ' . $pacienteNombre;
            Log::info($logMessage);
        }

        // Devolver los detalles de la cita si están disponibles, siempre como JSON
        return response()->json(['success' => true, 'cita' => $cita ?? null]);
    }

    public function index()
    {
        // Obtener todas las citas de la base de datos
        $citas = Cita::all();

        return response()->json(['success' => true, 'citas' => $citas]);
    }
}
