@extends('adminlte::page')

@section('title', isset($medicamento->id) ? 'Editar Medicamento' : 'Agregar Medicamento')

@section('content_header')
    <h1>{{ isset($medicamento->id) ? 'Editar Medicamento' : 'Agregar Medicamento'}}</h1>
@stop

@section('content')
    <div>
    <form action="{{ route('guardar.medicamento') }}" method="post">
    @csrf
    <input type="hidden" name="id" value="{{ $medicamento->id }}">
    <label for="codigo">Código:</label><br>
    <input type="text" class="form-control" id="codigo" name="codigo" value="{{ $medicamento->codigo }}" required><br>
    <label for="descripcion">Descripción:</label><br>
    <input type="text" class="form-control"id="descripcion" name="descripcion" value="{{ $medicamento->descripcion }}" required><br>
    <label for="precio">Precio:</label><br>
    <input type="number" class="form-control"id="precio" name="precio" value="{{ $medicamento->precio }}" required><br>
    <label for="fecha_caducidad">Fecha de caducidad:</label><br>
    <input type="date" class="form-control"id="fecha_caducidad" name="fecha_caducidad" value="{{ $medicamento->fecha_caducidad }}" required><br>
    <label for="existencia">Existencia:</label><br>
    <input type="number" class="form-control" id="existencia" name="existencia" value="{{ $medicamento->existencia }}" required><br>
    <button type="submit" class="btn btn-primary">Guardar</button>
</form>

</div>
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
