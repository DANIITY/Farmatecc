@extends('adminlte::page')

@section('title', 'Lista de Medicamentos')

@section('content_header')
    <h1>Lista de Materiales usuados</h1>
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
                    <div class="card-header">Material Usado</div>

                    <div class="card-body">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Cita</th>
                                    
                                    <th>Material</th>
                                    <th>Cantidad</th>
                                    <th>Unidad</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($materiales_usados as $mateusu)
                                    <tr>
                                        <td>{{ $mateusu->id }}</td>
                                        
                                        <td>{{ $mateusu->id_cita }}</td>
                                        <td>{{ $mateusu->id_mate }}</td>
                                        <td>{{ $mateusu->canti }}</td>
                                        <td>{{ $mateusu->unidad }}</td>
                                        <td>
                                            <a href="{{ route('nueva.mateusu', ['id' => $mateusu->id]) }}" class="btn btn-primary">Editar</a>
                                            <form action="{{ route('borrar.mateusu') }}" method="POST" style="display:inline-block;">
                                                @csrf
                                                <input type="hidden" name="id" value="{{ $mateusu->id }}">
                                                <button type="submit" class="btn btn-danger" onclick="return confirm('¿Estás seguro de que deseas eliminar esta especialidad?');">Eliminar</button>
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