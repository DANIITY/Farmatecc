<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Especialidad;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DoctorController extends Controller
{
    public function index(Request $req)
    {
        $especialidades = Especialidad::all();
        if ($req->id) {
            $doctor = Doctor::find($req->id);
        } else {
            $doctor = new Doctor();
        }
        return view('doctor', compact('doctor', 'especialidades'));
    }

    public function list()
    {
        $doctores = Doctor::with('user')->get();
        return view('doctores', compact('doctores'));
    }

    public function listAPI()
    {
        $doctores = Doctor::all();
        return $doctores;
    }

    public function save(Request $req)
    {
        // Validar los datos del request
        $validatedData = $req->validate([
            'nombre' => 'required|string|max:255',
            'apellido_paterno' => 'required|string|max:255',
            'apellido_materno' => 'required|string|max:255',
            'id_especialidad' => 'required|integer|exists:especialidades,id',
            'cedula' => 'required|string|max:255',
            'telefono' => 'nullable|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . ($req->user_id ?? 'null'),
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($req->id != 0) {
            return $this->update($req); // Redirigir a la función de actualización si se proporciona un ID válido
        }

        // Crear un nuevo usuario
        $user = new User();
        $user->name = $req->nombre . ' ' . $req->apellido_paterno . ' ' . $req->apellido_materno;
        $user->email = $req->email;
        $user->password = Hash::make($req->password);
        $user->save();

        // Crear un nuevo doctor y asociarlo al usuario
        $doctor = new Doctor();
        $doctor->nombre = $req->nombre;
        $doctor->apellido_paterno = $req->apellido_paterno;
        $doctor->apellido_materno = $req->apellido_materno;
        $doctor->id_especialidad = $req->id_especialidad;
        $doctor->cedula = $req->cedula;
        $doctor->telefono = $req->telefono;
        $doctor->user_id = $user->id;
        $doctor->save();

        return redirect()->route('doctores')->with('Éxito', 'Doctor y usuario guardados correctamente.');
    }

    public function update(Request $req)
{
    $validatedData = $req->validate([
        'id' => 'required|integer|exists:doctores,id',
        'nombre' => 'required|string|max:255',
        'apellido_paterno' => 'required|string|max:255',
        'apellido_materno' => 'required|string|max:255',
        'id_especialidad' => 'required|integer|exists:especialidades,id',
        'cedula' => 'required|string|max:255',
        'telefono' => 'nullable|string|max:255',
        'email' => 'required|string|email|max:255|unique:users,email,' . ($req->user_id ?? 'null') . ',id',
        'password' => 'nullable|string|min:8|confirmed',
    ]);

    $doctor = Doctor::find($req->id);
    if (!$doctor) {
        return redirect()->back()->with('Error', 'Doctor no encontrado.');
    }

    // Actualizar el usuario asociado al doctor si el correo electrónico ha cambiado
    $user = User::find($doctor->user_id);
    if ($req->email != $user->email) {
        $user->email = $req->email;
        $user->email_verified_at = null; // Requiere nueva verificación de correo electrónico
    }
    
    // Actualizar el nombre completo del usuario
    $user->name = $req->nombre . ' ' . $req->apellido_paterno . ' ' . $req->apellido_materno;
    $user->save();

    // Actualizar los datos del doctor
    $doctor->nombre = $req->nombre;
    $doctor->apellido_paterno = $req->apellido_paterno;
    $doctor->apellido_materno = $req->apellido_materno;
    $doctor->id_especialidad = $req->id_especialidad;
    $doctor->cedula = $req->cedula;
    $doctor->telefono = $req->telefono;
    $doctor->save();

    return redirect()->route('doctores')->with('Éxito', 'Doctor actualizado correctamente.');
}

    public function saveAPI(Request $req)
    {
        $validatedData = $req->validate([
            'nombre' => 'required|string|max:255',
            'apellido_paterno' => 'required|string|max:255',
            'apellido_materno' => 'required|string|max:255',
            'id_especialidad' => 'required|integer|exists:especialidades,id',
            'cedula' => 'required|string|max:255',
            'telefono' => 'nullable|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . ($req->user_id ?? 'null'),
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($req->id != 0) {
            $doctor = Doctor::find($req->id);
        } else {
            $doctor = new Doctor();

            // Crear un nuevo usuario
            $user = new User();
            $user->name = $req->nombre . ' ' . $req->apellido_paterno . ' ' . $req->apellido_materno;
            $user->email = $req->email;
            $user->password = Hash::make($req->password);
            $user->save();

            // Asociar el usuario al doctor
            $doctor->user_id = $user->id;
        }

        $doctor->nombre = $req->nombre;
        $doctor->apellido_paterno = $req->apellido_paterno;
        $doctor->apellido_materno = $req->apellido_materno;
        $doctor->id_especialidad = $req->id_especialidad;
        $doctor->cedula = $req->cedula;
        $doctor->telefono = $req->telefono;
        $doctor->save();

        return "OK";
    }

    public function delete(Request $req)
    {
        $doctor = Doctor::find($req->id);
        if ($doctor) {
            $user = User::find($doctor->user_id);
            $doctor->delete();
            if ($user) {
                $user->delete();
            }
        }
        return redirect()->route('doctores')->with('Éxito', 'Doctor y usuario eliminados correctamente.');
    }

    public function deleteAPI(Request $req)
    {
        $doctor = Doctor::find($req->id);
        if ($doctor) {
            $user = User::find($doctor->user_id);
            $doctor->delete();
            if ($user) {
                $user->delete();
            }
        }
        return "ok";
    }

    // Método para el dashboard del doctor
    public function dashboard()
    {
        return view('home');
    }
}
