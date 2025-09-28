@extends('adminlte::page')

@section('title', isset($medirece->id) ? 'Editar Medicamento Recetado' : 'Agregar Medicamento Recetado')

@section('content_header')
    <h1>{{ isset($medirece->id) ? 'Editar Medicamento Recetado' : 'Agregar Medicamento Recetado' }}</h1>
@stop

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('guardar.medirece') }}" method="POST">
        @csrf
        <input type="hidden" name="id" value="{{ $medirece->id ?? '' }}">

        <div class="mb-3">
            <label for="id_cit" class="form-label">Cita:</label>
            <input type="hidden" name="id_cit" value="{{ $id_cit }}">
            <input type="text" class="form-control" value="{{ optional($citas->find($id_cit))->comentario }}" readonly>
        </div>

        <div class="mb-3">
            <label for="id_medi" class="form-label">Medicamento:</label>
            <select class="form-control" id="id_medi" name="id_medi" required>
                @foreach ($medicamentos as $medicamento)
                    <option value="{{ $medicamento->id }}" {{ (isset($medirece->id_medi) && $medicamento->id == $medirece->id_medi) ? 'selected' : '' }}>
                        {{ $medicamento->id }} - {{ $medicamento->descripcion }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="caant" class="form-label">Cantidad:</label>
            <input type="number" class="form-control" id="caant" name="caant" value="{{ $medirece->caant ?? '' }}" required>
        </div>

        <div class="mb-3">
            <label for="cada" class="form-label">Cada hora:</label>
            <input type="text" class="form-control" id="cada" name="cada" value="{{ $medirece->cada ?? '' }}" required>
        </div>

        <div class="mb-3">
            <label for="pordias" class="form-label">Por cuantos días:</label>
            <input type="text" class="form-control" id="pordias" name="pordias" value="{{ $medirece->pordias ?? '' }}" required>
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
