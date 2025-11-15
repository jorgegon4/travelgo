@extends('layouts.app')

@section('content')
<h2>Alertas Activas</h2>

<table border="1" cellpadding="5">
  <tr><th>Paquete</th><th>Mensaje</th><th>Fecha</th></tr>
  @foreach($alertas as $alerta)
    <tr>
      <td>{{ $alerta->paquete->titulo }}</td>
      <td>{{ $alerta->mensaje }}</td>
      <td>{{ $alerta->fecha_generada }}</td>
    </tr>
  @endforeach
</table>
@endsection
