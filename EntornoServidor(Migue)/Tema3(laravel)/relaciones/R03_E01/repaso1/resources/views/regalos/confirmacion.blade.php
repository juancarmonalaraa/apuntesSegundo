@extends('layouts.app')
@section('titulo', 'Confirmación')
@section('contenido')
<h1>Presupuesto</h1>
<p>Cliente: {{ $nombre }}</p>
<p>Lote: {{ $regalo['nombre'] }}</p>
<p>Cantidad: {{ $cantidad }}</p>
<p>Envoltorio: {{ $envoltorio }}</p>
<p>Precio unitario: {{ $precio }} €</p>
<p>Total: {{ $total }} €</p>
<a href="{{ route('regalos.index') }}">Volver al catálogo</a>
@endsection
