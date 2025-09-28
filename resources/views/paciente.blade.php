@extends('adminlte::page')

@section('title', isset($paciente->id) ? 'Editar Paciente' : 'Agregar Paciente')

@section('content_header')
    <h1>{{ isset($paciente->id) ? 'Editar Paciente' : 'Agregar Paciente' }}</h1>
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

            <form action="{{ isset($paciente->id) ? route('actualizar.paciente', ['id' => $paciente->id]) : route('guardar.paciente') }}" method="POST">
                @csrf
                @if(isset($paciente->id))
                    @method('PUT') {{-- Agrega este campo para indicar que la solicitud es PUT --}}
                @endif

                <input type="hidden" name="id" value="{{ $paciente->id ?? 0 }}">
                <input type="hidden" name="user_id" value="{{ $paciente->user_id ?? 0 }}">

                <div class="form-group">
                    <label for="nombre">Nombre</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" value="{{ old('nombre', $paciente->nombre ?? '') }}" required>
                </div>

                <div class="form-group">
                    <label for="ApPat">Apellido Paterno</label>
                    <input type="text" class="form-control" id="ApPat" name="ApPat" value="{{ old('ApPat', $paciente->ApPat ?? '') }}" required>
                </div>

                <div class="form-group">
                    <label for="ApMat">Apellido Materno</label>
                    <input type="text" class="form-control" id="ApMat" name="ApMat" value="{{ old('ApMat', $paciente->ApMat ?? '') }}" required>
                </div>

                <div class="form-group">
                    <label for="tele">Número de teléfono</label>
                    <input type="text" class="form-control" id="tele" name="tele" value="{{ old('tele', $paciente->tele ?? '') }}">
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $paciente->user->email ?? '') }}" required>
                </div>

                {{-- Mostrar campos de contraseña solo cuando no hay un paciente definido --}}
                @if(!isset($paciente->id))
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">Confirm Password</label>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                    </div>
                @endif

              

                <button type="submit" class="btn btn-primary">{{ isset($paciente->id) ? 'Actualizar' : 'Guardar' }}</button>
            </form>
        </div>
    </div>
@stop
