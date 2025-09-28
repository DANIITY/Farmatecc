@extends('adminlte::page')

@section('title', isset($cita->id) ? 'Editar Cita' : 'Agregar Cita')

@section('content_header')
    <h1>{{ isset($cita->id) ? 'Editar Cita' : 'Agregar Cita'}}</h1>
@stop

@section('content')
    <form action="{{ route('guardar.cita') }}" method="POST">
        @csrf
        <input type="hidden" name="id" value="{{ $cita->id }}">

        <div>
            <label for="fech" class="form-label">Fecha de cita:</label><br>
            <input type="date" id="fech" name="fech"  class="form-control" value="{{ $cita->fech }}" required><br>
        </div>

        <div class="mb-3">
            <label for="especialidad_nombre" class="form-label">Especialidad:</label><br>
            <input type="text" id="especialidad_nombre" name="especialidad_nombre" class="form-control" value="{{ $cita->especialidad->nombre ?? '' }}" readonly><br>
            <input type="hidden" id="id_espe" name="id_espe" value="{{ $cita->id_espe }}"><!-- Campo oculto para el ID -->
        </div>

        @if (isset($cita->id))
        <div class="mb-3">
    <label for="doctor_nombre" class="form-label">Doctor asignado:</label><br>
    <input type="text" id="doctor_nombre" name="doctor_nombre" class="form-control" value="{{ $cita->doctor->nombre ?? '' }}" readonly><br>
</div>
            <div class="mb-3">
                <label for="id_con" class="form-label">Consultorio:</label>
                <select class="form-control" id="id_con" name="id_con" required>
                    @foreach ($consultorios as $consultorio)
                        <option value="{{ $consultorio->id }}" {{ $cita->id_con == $consultorio->id ? 'selected' : '' }}>
                            {{ $consultorio->numero }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
    <label for="comentario" class="form-label">Nombre completo del paciente:</label><br>
    <input type="text" id="comentario" name="comentario" class="form-control" value="{{ $cita->comentario ?? '' }}" readonly><br>
</div>
        @endif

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
            text-transform: uppercase;
        }
        .m-b-md {
            margin-bottom: 30px;
        }
    </style>
@stop

@section('js')
    <script> console.log("Hi, I'm using the Laravel-AdminLTE package!"); </script>
@stop
