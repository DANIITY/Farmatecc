@extends('adminlte::page')

@section('title', 'Cita registro')

@section('content_header')
    <h1>Agregar Cita</h1>
@stop

@section('content')
    
<div>
    <form action="{{ route('guardar.citas_acep') }}" method="POST">
        @csrf
        <input type="hidden" name="id" value="{{ $citasAcep->id ?? 0 }}">
        <input type="text" name="id_cita" value="{{ $citasAcep->id_cita ?? '' }}">
        <input type="date" name="fech" value="{{ $citasAcep->fech ?? '' }}">
        <select name="id_espe">
            @foreach($especialidades as $especialidad)
                <option value="{{ $especialidad->id }}" {{ (isset($citasAcep->id_espe) && $citasAcep->id_espe == $especialidad->id) ? 'selected' : '' }}>
                    {{ $especialidad->nombre }}
                </option>
            @endforeach
        </select>
        <select name="id_doc">
            @foreach($doctores as $doctor)
                <option value="{{ $doctor->id }}" {{ (isset($citasAcep->id_doc) && $citasAcep->id_doc == $doctor->id) ? 'selected' : '' }}>
                    {{ $doctor->nombre }}
                </option>
            @endforeach
        </select>
        <button type="submit">Guardar</button>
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