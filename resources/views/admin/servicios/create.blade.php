@extends('layouts.admin')

@section('titulo', 'Nuevo servicio')

@section('contenido')
<div class="adm-encabezado">
  <h1>Nuevo servicio</h1>
</div>
@include('admin.servicios._form', ['servicio' => $servicio])
@endsection
