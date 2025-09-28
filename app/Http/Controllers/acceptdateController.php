<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Doctor;
use App\Models\Especialidad;
use App\Models\Cita;
use App\Models\acceptdate;
use App\Models\citasAcep;

class acceptdateController extends Controller
{
    public function index(Request $req){
        $citas = Cita::all(); // Asegúrate de obtener todas las citas o las necesarias
        $especialidades = Especialidad::all();
        $doctores = Doctor::all();
        
        if($req->id){
            $citasAcep = citasAcep::find($req->id);
        } else {
            $citasAcep = new citasAcep();
        }
        return view('citasAcep', compact('citasAcep','citas', 'especialidades', 'doctores'));
    }
    

    public function list(){
        $citasAcep = citasAcep::all();
        return view('citasAcep',compact('citasAcep')); // Primero es el nombre de la vista y el compact es el nombre de la tabla
    }

    public function listT(){
        $citasAcep = citasAcep::all();
        return view('citasAcep',compact('citasAcep'));
    }

    public function listAPI(){
        $citasAcep = citasAcep::all();
        return $citasAcep;
    }

    public function save(Request $req){
        if($req->id != 0){
            $citasAcep = citasAcep::find($req->id);
        } else {
            $citasAcep = new citasAcep();
        }

        $citasAcep->id_cita = $req->id_cita; // Asignar id_cita
        $citasAcep->fech = $req->fech;
        $citasAcep->id_espe = $req->id_espe;
        $citasAcep->id_doc = $req->id_doc;
        $citasAcep->save();  
        return redirect()->route('citasAcep');
    }

    public function saveAPI(Request $req){
        if($req->id != 0){
            $citasAcep = citasAcep::find($req->id);
        } else {
            $citasAcep = new citasAcep();
        }

        $citasAcep->id_cita = $req->id_cita; // Asignar id_cita
        $citasAcep->fech = $req->fech;
        $citasAcep->id_espe = $req->id_espe;
        $citasAcep->id_doc = $req->id_doc;
        $citasAcep->save();

        return 'Ok';
    }

    public function delete(Request $req){
        $citasAcep = citasAcep::find($req->id);
        $citasAcep->delete();
        return redirect()->route('citasAcep');
    }

    public function deleteAPI(Request $req){
        $citasAcep = citasAcep::find($req->id);
        $citasAcep->delete();
        return "ok";
    }
}
