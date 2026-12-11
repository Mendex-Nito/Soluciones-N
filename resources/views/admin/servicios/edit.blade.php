@extends('layouts.admin')

@section('titulo', 'Editar servicio')

@section('contenido')
<div class="adm-encabezado">
  <h1>Editar servicio</h1>
</div>
@include('admin.servicios._form', ['servicio' => $servicio])
@endsection
