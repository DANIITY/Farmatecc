@extends('adminlte::page')

@section('title', isset($material->id) ? 'Editar Material' : 'Agregar Material')

@section('content_header')
    <h1>{{ isset($material->id) ? 'Editar Material' : 'Agregar Material'}}</h1>
@stop

@section('content')
    <div>
    <form action="{{ route('guardar.material') }}" method="post">
    @csrf
    <input type="hidden" name="id" value="{{ $material->id }}">
    <label for="codigo">Código:</label>
    <input type="text" class="form-control" id="codigo" name="codigo" value="{{ $material->codigo }}" required><br>
    <label for="descrip">Descripción:</label>
<input type="text" class="form-control" id="descrip" name="descrip" value="{{ $material->descrip }}" required><br>
    <label for="pres">Precio:</label>
<input type="number" class="form-control" id="pres" name="pres" value="{{ $material->pres }}" required><br>

    <label for="fecha_caducidad">Fecha de caducidad:</label><br>
    <input type="date" class="form-control" id="fec_cad" name="fec_cad" value="{{ $material->fec_cad }}" required><br>
    <label for="existencia">Existencia:</label><br>
    <input type="number" class="form-control" id="exis" name="exis" value="{{ $material->exis }}" required><br>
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
