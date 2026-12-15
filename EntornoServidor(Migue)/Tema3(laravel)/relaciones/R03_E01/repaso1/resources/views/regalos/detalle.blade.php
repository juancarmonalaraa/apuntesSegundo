@extends('layouts.app')
@section('titulo', 'Ficha')
@section('contenido')
<h1>{{ $regalo['nombre'] }}</h1>
<p>Precio unitario: {{ $regalo['precio'] }} €</p>
<p>Tipo: {{ $regalo['tipo'] }}</p>
<a href="{{ route('regalos.formulario', ['id' => $regalo['id']]) }}">Solicitar presupuesto</a>
@endsection
