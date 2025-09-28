<?php

namespace App\Http\Controllers;

use App\Models\Paciente;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PacienteController extends Controller
{
    public function index(Request $req)
    {
        if ($req->id) {
            $paciente = Paciente::find($req->id);
        } else {
            $paciente = new Paciente();
        }
        return view('paciente', compact('paciente'));
    }

    public function listAPI()
    {
        $pacientes = Paciente::all();
        return response()->json($pacientes);
    }

    public function getByEmail(Request $req)
    {
        $email = $req->query('email');
        $paciente = Paciente::whereHas('user', function ($query) use ($email) {
            $query->where('email', $email);
        })->first();

        if ($paciente) {
            return response()->json($paciente);
        } else {
            return response()->json(['message' => 'Paciente no encontrado'], 404);
        }
    }

    public function saveAPI(Request $req)
    {
        try {
            $rules = [
                'nombre' => 'required|string|max:255',
                'ApPat' => 'required|string|max:255',
                'ApMat' => 'required|string|max:255',
                'tele' => 'required|string|max:20',
                'email' => 'required|string|email|max:255',
                'password' => 'nullable|string|min:8|confirmed',
            ];

            // Agregar la regla de unicidad del email sólo si se está actualizando un paciente existente
            if ($req->id) {
                $rules['email'] .= '|unique:users,email,' . $req->id;
            } else {
                $rules['email'] .= '|unique:users,email';
            }

            $validatedData = $req->validate($rules);

            if ($req->id) {
                $paciente = Paciente::find($req->id);
                if (!$paciente) {
                    return response()->json(['error' => 'Paciente no encontrado'], 404);
                }
                $user = $paciente->user;
            } else {
                $user = new User();
                $paciente = new Paciente();
                $user->rol = 'p';
            }

            $user->name = $req->nombre . ' ' . $req->ApPat . ' ' . $req->ApMat;
            $user->email = $req->email;
            if ($req->password) {
                $user->password = Hash::make($req->password);
            }
            $user->save();

            $paciente->idusr = $user->id; // Ensure idusr is set
            $paciente->nombre = $req->nombre;
            $paciente->ApPat = $req->ApPat;
            $paciente->ApMat = $req->ApMat;
            $paciente->tele = $req->tele;
            $paciente->email = $req->email;
            if ($req->password) {
                $paciente->password = Hash::make($req->password);
            }
            $paciente->save();

            return response()->json(['message' => 'Paciente guardado correctamente'], 200);
        } catch (\Exception $e) {
            \Log::error('Error saving paciente: ' . $e->getMessage());
            return response()->json(['error' => 'Error al guardar el paciente', 'details' => $e->getMessage()], 500);
        }
    }

    public function save(Request $req)
    {
        $validatedData = $req->validate([
            'nombre' => 'required|string|max:255',
            'ApPat' => 'required|string|max:255',
            'ApMat' => 'required|string|max:255',
            'tele' => 'required|string|max:20',
            'email' => 'required|string|email|max:255|unique:users,email,' . $req->id,
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        if ($req->id != 0) {
            $paciente = Paciente::find($req->id);
            if (!$paciente) {
                return redirect()->route('pacientes')->with('error', 'Paciente no encontrado');
            }
            $user = $paciente->user;
        } else {
            $user = new User();
            $paciente = new Paciente();
            $user->rol = 'p';
        }

        $user->name = $req->nombre . ' ' . $req->ApPat . ' ' . $req->ApMat;
        $user->email = $req->email;
        if ($req->password) {
            $user->password = Hash::make($req->password);
        }
        $user->save();

        $paciente->idusr = $user->id; // Ensure idusr is set
        $paciente->nombre = $req->nombre;
        $paciente->ApPat = $req->ApPat;
        $paciente->ApMat = $req->ApMat;
        $paciente->tele = $req->tele;
        $paciente->email = $req->email;
        $paciente->password = $req->password ? Hash::make($req->password) : $paciente->password;

        $paciente->save();

        return redirect()->route('pacientes')->with('success', 'Paciente guardado correctamente');
    }

    public function list()
    {
        $pacientes = Paciente::all();
        return view('pacientes', compact('pacientes'));
    }

    public function updateAPI(Request $req)
    {
        \Log::info('Solicitud de actualización recibida', $req->all());
    
        $paciente = Paciente::find($req->id);
        if (!$paciente) {
            return response()->json(['error' => 'Paciente no encontrado'], 404);
        }
    
        $user = $paciente->user;
        $user->name = $req->nombre . ' ' . $req->ApPat . ' ' . $req->ApMat;
        $user->email = $req->email;
        if ($req->password) {
            $user->password = \Hash::make($req->password);
        }
        $user->save();
    
        $paciente->nombre = $req->nombre;
        $paciente->ApPat = $req->ApPat;
        $paciente->ApMat = $req->ApMat;
        $paciente->tele = $req->tele;
        $paciente->save();
    
        return response()->json(['message' => 'Paciente actualizado correctamente'], 200);
    }

    public function update(Request $req, $id)
    {
        $paciente = Paciente::find($id);
        if (!$paciente) {
            return response()->json(['error' => 'Paciente no encontrado'], 404);
        }

        $user = $paciente->user;
        $user->name = $req->nombre . ' ' . $req->ApPat . ' ' . $req->ApMat;
        $user->email = $req->email;
        if ($req->password) {
            $user->password = Hash::make($req->password);
        }
        $user->save();

        $paciente->nombre = $req->nombre;
        $paciente->ApPat = $req->ApPat;
        $paciente->ApMat = $req->ApMat;
        $paciente->tele = $req->tele;
        $paciente->save();

        return redirect()->route('pacientes')->with('success', 'Paciente guardado correctamente');
    }

    public function deleteAPI(Request $req)
    {
        $paciente = Paciente::find($req->id);
        if ($paciente) {
            $paciente->user->delete();
            $paciente->delete();
        }
        return response()->json(['message' => 'Paciente eliminado correctamente'], 200);
    }

    public function getPacienteByUserId($idusr)
    {
        $paciente = Paciente::where('idusr', $idusr)->first();

        if (!$paciente) {
            return response()->json(['error' => 'Paciente no encontrado'], 404);
        }

        return response()->json($paciente);
    }

    public function validarContrasena(Request $req)
    {
        $user = User::find($req->id);
    
        if (!$user) {
            return response()->json(['valid' => false, 'message' => 'Usuario no encontrado'], 404);
        }
    
        if (Hash::check($req->currentPassword, $user->password)) {
            if ($req->newPassword) {
                $user->password = Hash::make($req->newPassword);
                $user->save();
                return response()->json(['valid' => true, 'message' => 'Contraseña actualizada correctamente'], 200);
            } else {
                return response()->json(['valid' => true, 'message' => 'Contraseña actual verificada pero no se proporcionó una nueva contraseña'], 200);
            }
        } else {
            return response()->json(['valid' => false, 'message' => 'Contraseña actual incorrecta'], 200);
        }
    }
    public function actualizar(Request $req)
{
    $paciente = Paciente::find($req->id);

    if (!$paciente) {
        return response()->json(['error' => 'Paciente no encontrado'], 404);
    }

    $user = $paciente->user;
    $user->name = $req->nombre . ' ' . $req->ApPat . ' ' . $req->ApMat;
    $user->email = $req->email;

    if ($req->newPassword) {
        $user->password = Hash::make($req->newPassword);
    }

    $user->save();

    $paciente->nombre = $req->nombre;
    $paciente->ApPat = $req->ApPat;
    $paciente->ApMat = $req->ApMat;
    $paciente->tele = $req->tele;
    $paciente->save();

    return response()->json(['message' => 'Paciente actualizado correctamente'], 200);
}

    
}
