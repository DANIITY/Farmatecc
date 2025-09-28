@extends('adminlte::page')

@section('title', 'Lista de Citas')

@section('content_header')
    <h1>Lista de Citas</h1>
@stop

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Mostrar solo citas con doctor asignado --}}
                @php
                    $hayCitasConDoctor = $citas->filter(function($cita) {
                        return $cita->doctor !== null;
                    })->isNotEmpty();
                @endphp

                @if ($hayCitasConDoctor)
                    <div class="card mb-4">
                        <div class="card-header">Citas agendadas</div>
                        <div class="card-body">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Fecha</th>
                                        <th>Especialidad</th>
                                        <th>Doctor</th>
                                        <th>Consultorio</th>
                                        <th>Nombre del paciente</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($citas as $cita)
                                        @if ($cita->doctor)
                                            <tr>
                                                <td>{{ $cita->id }}</td>
                                                <td>{{ $cita->fech }}</td>
                                                <td>{{ $cita->especialidad->nombre }}</td>
                                                <td>{{ $cita->doctor->nombre }}</td>
                                                <td>{{ $cita->consultorio->numero }}</td>
                                                <td>{{ $cita->comentario }}</td>
                                                <td>
                                                    <a href="{{ route('nueva.medirece', ['id_cit' => $cita->id]) }}" class="btn btn-primary">Agregar Medicamento</a>
                                                    <a href="{{ route('citasEdit.cita', ['id' => $cita->id]) }}" class="btn btn-primary">Editar en citas</a>
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif

                {{-- Tabla de citas por aceptar --}}
                @php
                    // Obtener la especialidad del doctor autenticado
                    $doctorEspecialidadId = Auth::user()->doctor->especialidad->id ?? null;

                    // Filtrar las citas por aceptar para mostrar solo doctores con la especialidad del doctor autenticado
                    $citasPorAceptar = $citas->filter(function($cita) use ($doctorEspecialidadId) {
                        return !$cita->doctor && $cita->especialidad->id === $doctorEspecialidadId;
                    });
                @endphp

                <div class="card">
                    <div class="card-header">Citas por aceptar</div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Paciente</th>
                                    <th>Fecha</th>
                                    <th>Especialidad</th>
                                    <th>Doctor</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($citasPorAceptar as $cita)
                                    <tr>
                                        <td>{{ $cita->id }}</td>
                                        <td>{{ $cita->comentario }}</td>
                                        <td>{{ $cita->fech }}</td>
                                        <td>{{ $cita->especialidad->nombre }}</td>
                                        <td>
                                            @php
                                                // Obtener los doctores con la especialidad correspondiente
                                                $doctoresPorEspecialidad = \App\Models\Doctor::where('id_especialidad', $cita->especialidad->id)->get();
                                            @endphp
                                            @if ($doctoresPorEspecialidad->isNotEmpty())
                                                @foreach ($doctoresPorEspecialidad as $doctor)
                                                    <div>{{ $doctor->nombre }}</div>
                                                @endforeach
                                            @else
                                                No Asignado
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('editar.cita', ['id' => $cita->id]) }}" class="btn btn-primary">Aceptar</a>
                                            <form action="{{ route('borrar.cita') }}" method="POST" style="display:inline-block;">
                                                @csrf
                                                <input type="hidden" name="id" value="{{ $cita->id }}">
                                                <button type="submit" class="btn btn-danger" onclick="return confirm('¿Estás seguro de que deseas rechazar esta cita?');">Rechazar</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
