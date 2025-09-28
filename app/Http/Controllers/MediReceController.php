<?php

namespace App\Http\Controllers;

use App\Models\MediRece;
use App\Models\Cita;
use App\Models\Medicamento;
use App\Models\Paciente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MediReceController extends Controller
{
    public function index(Request $req)
    {
        // Obtener el doctor autenticado
        $doctor = Auth::user()->doctor;

        // Obtener citas para el doctor autenticado
        $citas = Cita::where('id_doc', $doctor->id)->get();

        // Obtener todos los medicamentos y pacientes
        $medicamentos = Medicamento::all();
        $pacientes = Paciente::all();

        // Filtrar materiales recetados basados en las citas del doctor autenticado
        $medireces = MediRece::whereIn('id_cit', $citas->pluck('id'))->get();

        if ($req->id) {
            $medirece = MediRece::find($req->id);
        } else {
            $medirece = new MediRece();
        }

        return view('medirece', compact('medirece', 'citas', 'medicamentos', 'pacientes', 'medireces'));
    }

    public function list()
    {
        // Obtener el doctor autenticado
        $doctor = Auth::user()->doctor;

        // Obtener citas para el doctor autenticado
        $citas = Cita::where('id_doc', $doctor->id)->get();

        // Filtrar materiales recetados basados en las citas del doctor autenticado
        $materiales_recetado = MediRece::whereIn('id_cit', $citas->pluck('id'))->get();

        return view('materiales_recetado', compact('materiales_recetado'));
    }

    public function listAPI(Request $request){
        $idPaciente = $request->query('id_paciente');
    
        if ($idPaciente) {
            $materiales_recetado = MediRece::whereHas('cita', function ($query) use ($idPaciente) {
                $query->where('id_paciente', $idPaciente);
            })->get();
        } else {
            $materiales_recetado = MediRece::all();
        }
    
        return response()->json($materiales_recetado);
    }

    public function save(Request $req){
        // Buscar el medicamento por su ID
        $medicamento = Medicamento::find($req->id_medi);

        // Verificar si el medicamento ya ha sido recetado las veces permitidas
        $totalRecetado = MediRece::where('id_medi', $req->id_medi)->count();
        $maxPermitido = $medicamento->existencia; // Asegúrate de tener este campo en tu tabla de medicamentos

        if ($totalRecetado >= $maxPermitido) {
            return redirect()->back()->withErrors(['msg' => '!Uhh¡ Se acabó la existencia del medicamento, Solicita o selecciona otra opción.']);
        }

        // Guardar el registro si la validación pasa
        if ($req->id != 0) {
            $medirece = MediRece::find($req->id);
        } else {
            $medirece = new MediRece();
        }

        $medirece->id_cit = $req->id_cit;
        $medirece->id_medi = $req->id_medi;
        $medirece->caant = $req->caant;
        $medirece->cada = $req->cada;
        $medirece->pordias = $req->pordias;
        $medirece->save();

        return redirect()->route('materiales_recetado');
    }
    
    public function create($id_cit = null)
{
    $citas = Cita::all();
    $medicamentos = Medicamento::all();
    $medirece = new MediRece(); // Para una nueva receta
    
    // Puedes añadir lógica para manejar $id_cit si es necesario
    if ($id_cit) {
        $medirece = MediRece::where('id_cit', $id_cit)->first();
    }

    return view('medirece', compact('citas', 'medicamentos', 'medirece', 'id_cit'));
}






    public function saveAPI(Request $req){
        // Buscar el medicamento por su ID
        $medicamento = Medicamento::find($req->id_medi);

        // Verificar si el medicamento ya ha sido recetado las veces permitidas
        $totalRecetado = MediRece::where('id_medi', $req->id_medi)->count();
        $maxPermitido = $medicamento->existencia; // Asegúrate de tener este campo en tu tabla de medicamentos

        if ($totalRecetado >= $maxPermitido) {
            return response()->json(['error' => '!Uhh¡ Se acabó la existencia del medicamento, Solicita o selecciona otra opción'], 400);
        }

        // Guardar el registro si la validación pasa
        if ($req->id != 0) {
            $medirece = MediRece::find($req->id);
        } else {
            $medirece = new MediRece();
        }

        $medirece->id_cit = $req->id_cit;
        $medirece->id_medi = $req->id_medi;
        $medirece->caant = $req->caant;
        $medirece->cada = $req->cada;
        $medirece->pordias = $req->pordias;
        $medirece->save();

        return response()->json(['message' => 'Medicamento recetado guardado correctamente.'], 200);
    }

    public function delete(Request $req){
        $medirece = MediRece::find($req->id);
        $medirece->delete();
        return redirect()->route('materiales_recetado');
    }

    public function deleteAPI(Request $req){
        $medirece = MediRece::find($req->id);
        $medirece->delete();
        return response()->json(['message' => 'Medicamento recetado eliminado correctamente.'], 200);
    }
}
