<?php

namespace App\Http\Controllers;

use App\Models\Paciente;
use App\Models\Cita;
use App\Models\Consultorio;
use App\Models\Doctor;
use App\Models\MediRece;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\Especialidad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CitaController extends Controller
{
    public function index()
    {
        $especialidades = Especialidad::all();
        $doctores = Doctor::all();
        $consultorios = Consultorio::all();
        $cita = new Cita();
        $materiales_recetado = MediRece::all();
        return view('cita', compact('cita', 'especialidades', 'doctores', 'consultorios', 'materiales_recetado'));
    }

    public function editar($id)
{
    // Obtener la cita
    $cita = Cita::find($id);
    if (!$cita) {
        abort(404); // Si no se encuentra la cita, mostrar un error 404
    }

    // Obtener la especialidad de la cita
    $especialidadId = $cita->id_espe; // Asumiendo que id_espe es el campo de especialidad en la cita

    // Obtener las especialidades, doctores y consultorios
    $especialidades = Especialidad::all();
    $doctores = Doctor::where('id_especialidad', $especialidadId)->get(); // Filtrar doctores por la especialidad de la cita
    $consultorios = Consultorio::all();
    $materiales_recetado = MediRece::all();

    // Pasar los datos a la vista
    return view('cita', compact('cita', 'especialidades', 'doctores', 'consultorios', 'materiales_recetado'));
}

    
    public function citasEdit($id)
{
    $especialidades = Especialidad::all();
        $doctores = Doctor::all();
        $consultorios = Consultorio::all();
        $cita = Cita::find($id);
        $materiales_recetado = MediRece::all();
    return view('citaEdit', compact('cita', 'especialidades', 'doctores', 'consultorios', 'materiales_recetado'));
}



public function list()
{
    // Obtener el doctor autenticado
    $doctor = Auth::user()->doctor;

    // Filtrar las citas para mostrar las que están asignadas al doctor autenticado o no tienen ningún doctor asignado
    $citas = Cita::where('id_doc', $doctor->id)
                 ->orWhereNull('id_doc')
                 ->get();

    // Obtener todos los materiales recetados
    $materiales_recetado = MediRece::all();

    // Pasar los datos a la vista
    return view('citas', compact('citas', 'materiales_recetado'));
}
   

public function listT()
{
    $citas = Cita::all();
    $materiales_recetado = MediRece::with('cita', 'medicamento')->get();
    return view('citasAcep', compact('citas', 'materiales_recetado'));
}


public function save(Request $req)
{
    $validated = $req->validate([
        'fech' => 'required|date',
        'id_espe' => 'required|exists:especialidades,id',
        'id_doc' => 'required|exists:doctores,id',
        'id_con' => 'required|exists:consultorios,id',
        'comentario' => 'nullable|string',
    ]);

    $fecha = $validated['fech'];
    $doctorId = $validated['id_doc'];
    $consultorioId = $validated['id_con'];

    DB::beginTransaction();

    try {
        $doctorEnConsultorioOcupado = Cita::where('id_doc', $doctorId)
            ->where('id_con', $consultorioId)
            ->whereDate('fech', $fecha)
            ->exists();

        $consultorioOcupado = Cita::where('id_con', $consultorioId)
            ->whereDate('fech', $fecha)
            ->exists();

        if ($doctorEnConsultorioOcupado) {
            DB::rollBack();
            return redirect()->back()->withErrors(['id_doc' => 'El doctor ya tiene una cita en este consultorio en la misma fecha.'])->withInput();
        }

        if ($consultorioOcupado) {
            DB::rollBack();
            return redirect()->back()->withErrors(['id_con' => 'El consultorio ya está ocupado en esta fecha.'])->withInput();
        }

        // Si todo está bien, procedemos a guardar la cita
        $cita = $req->id != 0 ? Cita::find($req->id) : new Cita();
        $cita->fech = $fecha;
        $cita->id_espe = $validated['id_espe'];
        $cita->id_doc = $doctorId;
        $cita->id_con = $consultorioId;
        $cita->comentario = $validated['comentario'] ?? '';
        
        // Añadimos registro de depuración antes de guardar
        \Log::info('Guardando cita', [
            'fech' => $cita->fech,
            'id_espe' => $cita->id_espe,
            'id_doc' => $cita->id_doc,
            'id_con' => $cita->id_con,
            'comentario' => $cita->comentario,
        ]);
        
        $cita->save();

        DB::commit();

        return redirect()->route('citas')->with('success', 'Cita guardada exitosamente');
    } catch (\Exception $e) {
        DB::rollBack();
        
        // Añadimos registro de depuración en caso de error
        \Log::error('Error al guardar la cita', [
            'error' => $e->getMessage()
        ]);
        
        return redirect()->back()->withErrors(['error' => 'Error al guardar la cita'])->withInput();
    }
}


public function eliminarDuplicados()
    {
        $citas = Cita::select('id_espe', 'fech', DB::raw('count(*) as total'))
            ->groupBy('id_espe', 'fech')
            ->having('total', '>', 1)
            ->get();

        foreach ($citas as $cita) {
            $duplicadas = Cita::where('id_espe', $cita->id_espe)
                ->whereDate('fech', $cita->fech)
                ->get();

            $keep = $duplicadas->shift(); // Mantener la primera y eliminar el resto

            foreach ($duplicadas as $dup) {
                $dup->delete();
            }
        }

        return redirect()->route('citas')->with('success', 'Citas duplicadas eliminadas exitosamente');
    }

    public function delete(Request $req)
    {
        $cita = Cita::find($req->id);
        $cita->delete();
        return redirect()->route('citas');
    }

     // Método para obtener citas del usuario autenticado
     public function getCitasForAuthenticatedUser()
     {
         $user = Auth::user();
         $userName = $user->name; // Obtén el nombre del usuario autenticado
     
         // Filtra las citas cuyo comentario contiene el nombre del usuario
         $citas = Cita::where('comentario', 'like', '%' . $userName . '%')->get();
     
         return response()->json(['success' => true, 'citas' => $citas]);
     }
     
     public function login(Request $request)
     {
         $credentials = $request->only('email', 'password');
 
         if (Auth::attempt($credentials)) {
             $user = Auth::user();
             $userIdentifier = Hash::make($user->email); // Crear un identificador único para el usuario
             $user->update(['user_identifier' => $userIdentifier]); // Guardar el identificador único en el usuario
 
             return response()->json([
                 'acceso' => 'ok',
                 'nombreUsuario' => $user->name,
                 'userIdentifier' => $userIdentifier
             ]);
         }
 
         return response()->json(['error' => 'Credenciales inválidas'], 401);
     }
 
     public function getCitasByUser(Request $request)
     {
         $userIdentifier = $request->query('userIdentifier');
         $user = User::where('user_identifier', $userIdentifier)->first();
 
         if (!$user) {
             return response()->json(['error' => 'Usuario no encontrado'], 404);
         }
 
         $citas = Cita::where('comentario', 'like', '%' . $user->name . '%')->get();
         return response()->json(['citas' => $citas]);
     }
     

    public function getByEmail($email)
    {
        $user = User::where('email', $email)->first();
        if ($user) {
            $paciente = Paciente::where('idusr', $user->id)->first();
            return response()->json($paciente);
        }
        return response()->json(['message' => 'Paciente no encontrado'], 404);
    }

    public function getPacienteByUserId($idusr)
    {
        $paciente = Paciente::where('idusr', $idusr)->with('user')->first();
        if ($paciente) {
            return response()->json($paciente);
        }
        return response()->json(['message' => 'Paciente no encontrado'], 404);
    }

    
    public function apiDelete(Request $req)
    {
        $cita = Cita::find($req->id);
        if ($cita) {
            $cita->delete();
            return response()->json(['message' => 'Cita eliminada exitosamente'], 200);
        }
        return response()->json(['message' => 'Cita no encontrada'], 404);
    }

    public function apiIndex()
    {
        $especialidades = Especialidad::all();
        $doctores = Doctor::all();
        $consultorios = Consultorio::all();
        $cita = new Cita();
        $materiales_recetado = MediRece::all();

        return response()->json([
            'cita' => $cita,
            'especialidades' => $especialidades,
            'doctores' => $doctores,
            'consultorios' => $consultorios,
            'materiales_recetado' => $materiales_recetado
        ]);
    }

    public function apiEditar($id)
    {
        $especialidades = Especialidad::all();
        $doctores = Doctor::all();
        $consultorios = Consultorio::all();
        $cita = Cita::find($id);
        $materiales_recetado = MediRece::all();

        if ($cita) {
            return response()->json([
                'cita' => $cita,
                'especialidades' => $especialidades,
                'doctores' => $doctores,
                'consultorios' => $consultorios,
                'materiales_recetado' => $materiales_recetado
            ]);
        }
        return response()->json(['message' => 'Cita no encontrada'], 404);
    }

    public function apiList()
    {
        $citas = Cita::all();
        $materiales_recetado = MediRece::all();

        return response()->json([
            'citas' => $citas,
            'materiales_recetado' => $materiales_recetado
        ]);
    }

    public function apiListT()
    {
        $citas = Cita::all();
        $materiales_recetado = MediRece::all();

        return response()->json([
            'citas' => $citas,
            'materiales_recetado' => $materiales_recetado
        ]);
    }
    public function store(Request $request)
{
    $request->validate([
        'id_espe' => 'required|exists:especialidades,id',
        'fech' => 'required|date',
        'comentario' => 'nullable|string',
        'id_paciente' => 'required|exists:pacientes,id' // Validar que el id_paciente existe en la tabla de pacientes
    ]);

    $cita = $request->id ? Cita::find($request->id) : new Cita(); // Verificar si es una actualización o una nueva cita

    $cita->id_espe = $request->input('id_espe');
    $cita->fech = $request->input('fech');
    $cita->comentario = $request->input('comentario', ''); // Guardar el comentario si está presente
    $cita->id_paciente = $request->input('id_paciente'); // Guardar el ID del paciente correctamente
    $cita->save();

    return response()->json(['message' => 'Cita guardada exitosamente', 'cita' => $cita], 200);
}
public function __construct()
{
    // Aplicar middleware de autenticación a los métodos que requieren usuario autenticado
    $this->middleware('auth')->only(['listAPI', 'apiListWithPatient']);
}

public function apiListWithPatient()
{
    $user = Auth::user(); // Obtén el usuario autenticado

    // Verifica si el usuario está autenticado
    if (!$user) {
        return response()->json([
            'error' => 'Usuario no autenticado'
        ], 401); // Código de estado 401 No autorizado
    }

    // Define el criterio de filtrado en el comentario (ajusta según tu necesidad)
    $criterio = $user->name; // o algún otro criterio

    // Filtra las citas cuyo comentario contiene el valor específico
    $citas = Cita::with(['paciente', 'consultorio']) // Incluye el modelo Consultorio
        ->where('comentario', 'like', '%' . $criterio . '%')
        ->get();

    return response()->json([
        'citas' => $citas
    ]);
}
// En CitaController.php
public function validar(Request $request)
{
    $id_espe = $request->query('id_espe');
    $fecha = $request->query('fech');

    // Verificar si ya existe una cita para la misma especialidad en la misma fecha
    $citaExistente = Cita::where('id_espe', $id_espe)
                         ->whereDate('fech', $fecha)
                         ->exists();

    return response()->json(['existe' => $citaExistente]);
}

public function guardar(Request $request)
{
    $request->validate([
        'id_espe' => 'required',
        'fech' => 'required|date',
    ]);

    // Verifica si ya existe una cita con la misma fecha y especialidad
    $existeCita = Cita::where('id_espe', $request->input('id_espe'))
        ->whereDate('fech', $request->input('fech'))
        ->exists();

    if ($existeCita) {
        return response()->json(['success' => false, 'message' => 'Ya existe una cita para esta especialidad en la misma fecha'], 400);
    }

    // Si no existe, guarda la nueva cita
    $cita = Cita::create([
        'id_espe' => $request->input('id_espe'),
        'fech' => $request->input('fech'),
        'comentario' => $request->input('comentario'),
    ]);

    return response()->json(['success' => true, 'cita' => $cita]);
}


}
