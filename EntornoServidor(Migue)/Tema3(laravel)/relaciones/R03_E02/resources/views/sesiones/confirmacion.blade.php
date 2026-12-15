@extends('layouts.app')
@section('titulo', 'Confirmación')
@section('contenido')
<h1>Presupuesto</h1>
<p>Cliente: {{ $nombre }}</p>
<p>Película: {{ $sesion['titulo'] }}</p>
<p>Hora: {{ $sesion['hora'] }}</p>
<p>Cantidad: {{ $cantidad }}</p>
<p>Tipo de entrada: {{ $tipo }}</p>
<p>Precio unitario: {{ $precio }} €</p>
<p>Total: {{ $total }} €</p>
<a href="{{ route('sesiones.index') }}">Volver a la cartelera</a>
@endsection
