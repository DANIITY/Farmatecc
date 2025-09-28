@extends('adminlte::page')

@section('title', 'Lista de Doctores')

@section('content_header')
    <h1>Lista de Doctores</h1>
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

                <div class="card">
                    <div class="card-header">Doctores</div>

                    <div class="card-body">
                        <table class="table table-bordered">
                            <thead>
                                <th>Usuario</th>
                                <th>Correo Electrónico</th>
                               
                                <th>Nombre</th>
                                <th>Apellido Paterno</th>
                                <th>Apellido Materno</th>
                                <th>Especialidad</th>
                                <th>Cédula</th>
                                <th>Teléfono</th>
                                <th>Acciones</th>
                            </thead>
                            <tbody>
                                @foreach ($doctores as $doctor)
                                    <tr>
                                        <td>{{ $doctor->user ? $doctor->user->name : 'N/A' }}</td>
                                        <td>{{ $doctor->user ? $doctor->user->email : 'N/A' }}</td>
                                       
                                        <td>{{ $doctor->nombre }}</td>
                                        <td>{{ $doctor->apellido_paterno }}</td>
                                        <td>{{ $doctor->apellido_materno }}</td>
                                        <td>{{ $doctor->especialidad ? $doctor->especialidad->nombre : '' }}</td>
                                        <td>{{ $doctor->cedula }}</td>
                                        <td>{{ $doctor->telefono }}</td>
                                        <td>
                                            <a href="{{ route('nueva.doctor', ['id' => $doctor->id]) }}" class="btn btn-primary">Editar</a>
                                            <form action="{{ route('borrar.doctor') }}" method="POST" style="display:inline-block;">
                                                @csrf
                                                <input type="hidden" name="id" value="{{ $doctor->id }}">
                                                <button type="submit" class="btn btn-danger" onclick="return confirm('¿Estás seguro de que deseas eliminar este doctor?');">Eliminar</button>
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
