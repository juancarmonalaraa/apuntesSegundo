@extends('layouts.app')
@section('titulo', 'Ficha')
@section('contenido')
<h1>{{ $sesion['titulo'] }}</h1>
<p>Hora: {{ $sesion['hora'] }}</p>
<p>General: {{ $sesion['general'] }} €</p>
<p>Reducida: {{ $sesion['reducida'] }} €</p>
<p>Tipo: {{ $sesion['tipo'] }}</p>
<a href="{{ route('sesiones.formulario', ['id' => $sesion['id']]) }}">Pedir entradas</a>
@endsection
