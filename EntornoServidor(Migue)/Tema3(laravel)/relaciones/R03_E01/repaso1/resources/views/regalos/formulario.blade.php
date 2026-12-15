@extends('layouts.app')
@section('titulo', 'Solicitud')
@section('contenido')
<h1>Solicitar presupuesto: {{ $regalo['nombre'] }}</h1>
<p>Precio unitario: {{ $regalo['precio'] }} €</p>
<form action="{{ route('regalos.guardar', ['id' => $regalo['id']]) }}" method="post">
    @csrf
    <p><label>Nombre <input type="text" name="nombre" value="{{ old('nombre') }}"></label></p>
    @error('nombre')
        <p>{{ $message }}</p>
    @enderror
    <p><label>Cantidad <input type="number" name="cantidad" value="{{ old('cantidad', 1) }}"></label></p>
    @error('cantidad')
        <p>{{ $message }}</p>
    @enderror
    <p><label>Envoltorio
        <select name="envoltorio">
            <option value="clasico" @if (old('envoltorio') === 'clasico') selected @endif>Clásico</option>
            <option value="navideno" @if (old('envoltorio') === 'navideno') selected @endif>Navideño</option>
        </select>
    </label></p>
    @error('envoltorio')
        <p>{{ $message }}</p>
    @enderror
    <button type="submit">Calcular presupuesto</button>
</form>
@endsection
