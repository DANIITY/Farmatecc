@extends('adminlte::page')

@section('title', 'Lista de Medicamentos')

@section('content_header')
    <h1>Lista de Medicamentos Recetados</h1>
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
                    <div class="card-header">Medicamento Recetado</div>

                    <div class="card-body">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Cita</th>
                                    <th>Paciente</th>
                                    <th>Medicamento</th>
                                    <th>FecCad</th>
                                    <th>Existencia</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($materiales_recetado as $medirece)
                                    <tr>
                                        <td>{{ $medirece->id }}</td>
                                        <td>{{ optional($medirece->cita)->id }}</td>
                                        <td>{{ optional($medirece->cita)->comentario }}</td>
                                        <td>{{ optional($medirece->medicamento)->id }} - {{ optional($medirece->medicamento)->descripcion }}</td>
                                        <td>{{ $medirece->caant }}</td>
                                        <td>{{ $medirece->cada }}</td>
                                        <td>{{ $medirece->pordias }}</td>
                                        <td>
                                            <a href="{{ route('nueva.medirece', ['id_cit' => $medirece->id_cit]) }}" class="btn btn-primary">Editar</a>

                                            <form action="{{ route('borrar.medirece') }}" method="POST" style="display:inline-block;">
                                                @csrf
                                                <input type="hidden" name="id" value="{{ $medirece->id }}">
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
