@extends('adminlte::page')

@section('title', 'Citas aceptadas')

@section('content_header')
    <h1>Agregar Cita</h1>
@stop

@section('content')
    <form action="{{ route('guardar.cita') }}" method="POST">
        @csrf
        <input type="hidden" name="id" value="{{ $citasAcep->id }}">
        
        <div>
            <label for="fech">Fecha de cita:</label><br>
            <input type="date" id="fech" name="fech" value="{{ $citasAcep->fech }}" required><br>
        </div>
        
        <div class="mb-3">
            <label for="id_espe" class="form-label">Especialidad:</label>
            <select class="form-control" id="id_espe" name="id_espe" required>
                @foreach ($especialidades as $especialidad)
                    <option value="{{ $especialidad->id }}" {{ $citasAcep->id_espe == $especialidad->id ? 'selected' : '' }}>
                        {{ $especialidad->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- New fields for authorization status and doctor assignment -->
        <div class="mb-3">
            <label for="status" class="form-label">Estado de la cita:</label>
            <select class="form-control" id="status" name="status" required>
                <option value="accepted" {{ $citasAcep->status == 'accepted' ? 'selected' : '' }}>Aceptada</option>
                <option value="rejected" {{ $citasAcep->status == 'rejected' ? 'selected' : '' }}>Rechazada</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="doctor_id" class="form-label">Asignar Doctor:</label>
            <select class="form-control" id="doctor_id" name="doctor_id" required>
                @foreach ($doctores as $doctor)
                    <option value="{{ $doctor->id }}" {{ $citasAcep->doctor_id == $doctor->id ? 'selected' : '' }}>
                        {{ $doctor->nombre }}
                    </option>
                @endforeach
            </select>
        </div>
        
        <button type="submit" class="btn btn-primary">Guardar</button>
    </form>
@stop

@section('css')
    <style>
        body {
            background-color: #f8fafc;
        }
        h1 {
            color: #636b6f;
        }
        .content {
            text-align: center;
        }
        .title {
            font-size: 84px;
        }
        .links > a {
            color: #636b6f;
            padding: 0 25px;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: .1rem;
            text-decoration: none;
            text-transform: uppercase.
        }
        .m-b-md {
            margin-bottom: 30px.
        }
    </style>
@stop

@section('js')
    <script> console.log("Hi, I'm using the Laravel-AdminLTE package!"); </script>
@stop
