@extends('layouts.app')
@section('titulo', 'Solicitud')
@section('contenido')
<h1>Pedir entradas: {{ $sesion['titulo'] }}</h1>
<p>Hora: {{ $sesion['hora'] }}</p>
<p>General: {{ $sesion['general'] }} €</p>
<p>Reducida: {{ $sesion['reducida'] }} €</p>
<form action="{{ route('sesiones.guardar', ['id' => $sesion['id']]) }}" method="post">
    @csrf
    <p><label>Nombre <input type="text" name="nombre" value="{{ old('nombre') }}"></label></p>
    @error('nombre')
        <p>{{ $message }}</p>
    @enderror
    <p><label>Tipo de entrada
        <select name="tipo">
            <option value="general" @if (old('tipo') === 'general') selected @endif>General</option>
            <option value="reducida" @if (old('tipo') === 'reducida') selected @endif>Reducida</option>
        </select>
    </label></p>
    @error('tipo')
        <p>{{ $message }}</p>
    @enderror
    <p><label>Cantidad <input type="number" name="cantidad" value="{{ old('cantidad', 1) }}"></label></p>
    @error('cantidad')
        <p>{{ $message }}</p>
    @enderror
    <button type="submit">Calcular presupuesto</button>
</form>
@endsection
