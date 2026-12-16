@extends('layouts.app')
@section('titulo', 'Cartelera')
@section('contenido')
<h1>Cartelera</h1>
@if (count($sesiones) === 0)
    <p>No hay sesiones</p>
@else
    <ul>
        @foreach ($sesiones as $sesion)
            <li>
                <a href="{{ route('sesiones.detalle', ['id' => $sesion['id']]) }}">{{ $sesion['titulo'] }}</a> · {{ $sesion['hora'] }} · General: {{ $sesion['general'] }} € · Reducida: {{ $sesion['reducida'] }} €
                @if ($sesion['tipo'] === 'familiar')
                    <strong>Sesión familiar</strong>
                @endif
            </li>
        @endforeach
    </ul>
@endif
@endsection
