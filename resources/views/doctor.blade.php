@extends('adminlte::page')

@section('title', isset($doctor->id) ? 'Editar Doctor' : 'Agregar Doctor')

@section('content_header')
    <h1>{{ isset($doctor->id) ? 'Editar Doctor' : 'Agregar Doctor' }}</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ isset($doctor->id) ? route('actualizar.doctor', ['id' => $doctor->id]) : route('guardar.doctor') }}" method="POST">
                @csrf
                @if(isset($doctor->id))
                    @method('PUT') {{-- Agrega este campo para indicar que la solicitud es PUT --}}
                @endif

                <input type="hidden" name="id" value="{{ $doctor->id ?? 0 }}">
                <input type="hidden" name="user_id" value="{{ $doctor->user_id ?? 0 }}">

                <div class="form-group">
                    <label for="nombre">Nombre</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" value="{{ old('nombre', $doctor->nombre ?? '') }}" required>
                </div>

                <div class="form-group">
                    <label for="apellido_paterno">Apellido Paterno</label>
                    <input type="text" class="form-control" id="apellido_paterno" name="apellido_paterno" value="{{ old('apellido_paterno', $doctor->apellido_paterno ?? '') }}" required>
                </div>

                <div class="form-group">
                    <label for="apellido_materno">Apellido Materno</label>
                    <input type="text" class="form-control" id="apellido_materno" name="apellido_materno" value="{{ old('apellido_materno', $doctor->apellido_materno ?? '') }}" required>
                </div>

                <div class="form-group">
                    <label for="id_especialidad">Especialidad</label>
                    <select class="form-control" id="id_especialidad" name="id_especialidad" required>
                        @foreach($especialidades as $especialidad)
                            <option value="{{ $especialidad->id }}" {{ (old('id_especialidad', $doctor->id_especialidad ?? '') == $especialidad->id) ? 'selected' : '' }}>
                                {{ $especialidad->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="cedula">Cédula</label>
                    <input type="text" class="form-control" id="cedula" name="cedula" value="{{ old('cedula', $doctor->cedula ?? '') }}" required>
                </div>

                <div class="form-group">
                    <label for="telefono">Teléfono</label>
                    <input type="text" class="form-control" id="telefono" name="telefono" value="{{ old('telefono', $doctor->telefono ?? '') }}">
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $doctor->user->email ?? '') }}" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Confirm Password</label>
                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                </div>

                <button type="submit" class="btn btn-primary">{{ isset($doctor->id) ? 'Actualizar' : 'Guardar' }}</button>
            </form>
        </div>
    </div>
@stop
