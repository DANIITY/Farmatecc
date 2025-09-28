@extends('adminlte::page')

@section('title', isset($mateusu->id) ? 'Editar Material Usado' : 'Agregar Material Usado')

@section('content_header')
    <h1>{{ isset($mateusu->id) ? 'Editar Material Usado' : 'Agregar Material Usado'}}</h1>
@stop

@section('content')
    
    
    <form action="{{ route('guardar.mateusu') }}" method="POST">
            @csrf
            <input type="hidden" name="id" value="{{ $mateusu->id }}">
            <div class="mb-3">
                <label for="id_cita" class="form-label">Cita</label>
                <select class="form-control" id="id_cita" name="id_cita" required>
                    
                     @foreach ($citas as $cita)
                     @if($cita->id)
                        <option value="{{ $cita->id }}">{{ $cita->id }}</option>
                        @endif
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="id_mate" class="form-label">Materiales:</label>
                <select class="form-control" id="id_mate" name="id_mate" required>
                    
                     @foreach ($materiales as $material)
                     @if($material->id)
                        <option value="{{ $material->id }}">{{ $material->id }}</option>
                        @endif
                    @endforeach
                </select>
            </div>
            <div>
            <label for="canti" class="mb-3">Cantidad:</label>
             <input type="number" class="form-control" id="canti" name="canti" value="{{ $mateusu->canti }}" required><br>
             </div>
            <div class="mb-3">
                <label for="unidad" class="form-label">Unidades:</label>
                <input type="number" class="form-control" id="unidad" name="unidad" value="{{$mateusu->unidad}}" required>
            </div>
            <button type="submit" class="btn btn-primary">Guardar</button>
        </form>
</div>
@stop

@section('css')
    {{-- Add here extra stylesheets --}}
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