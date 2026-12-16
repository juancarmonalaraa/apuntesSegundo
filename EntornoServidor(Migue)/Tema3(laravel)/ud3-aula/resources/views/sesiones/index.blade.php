<h1>Catálogo de talleres</h1>
<ul>
@foreach ($talleres as $taller)
<li>{{ $taller['nombre'] }} — {{ $taller['plazas'] }} plazas</li>
@endforeach
</ul>