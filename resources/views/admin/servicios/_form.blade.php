@php $editando = $servicio->exists; @endphp

<form class="formulario" method="POST"
      action="{{ $editando ? route('admin.servicios.update', $servicio) : route('admin.servicios.store') }}">
  @csrf
  @if ($editando)
    @method('PUT')
  @endif

  <div class="campo">
    <label for="nombre">Nombre del servicio</label>
    <input id="nombre" name="nombre" type="text" maxlength="100" value="{{ old('nombre', $servicio->nombre) }}" required>
    @error('nombre')<small class="error-campo">{{ $message }}</small>@enderror
  </div>

  <div class="campo">
    <label for="descripcion">Descripción</label>
    <textarea id="descripcion" name="descripcion" rows="5" maxlength="2000">{{ old('descripcion', $servicio->descripcion) }}</textarea>
    @error('descripcion')<small class="error-campo">{{ $message }}</small>@enderror
  </div>

  <div class="dos-col">
    <div class="campo">
      <label for="precio_base">Precio base (COP)</label>
      <input id="precio_base" name="precio_base" type="number" min="0" step="any" value="{{ old('precio_base', $servicio->precio_base) }}" required>
      @error('precio_base')<small class="error-campo">{{ $message }}</small>@enderror
    </div>

    <div class="campo">
      <label for="estado">Estado</label>
      <select id="estado" name="estado" required>
        @foreach (['activo', 'inactivo'] as $opcion)
          <option value="{{ $opcion }}" @selected(old('estado', $servicio->estado) === $opcion)>{{ ucfirst($opcion) }}</option>
        @endforeach
      </select>
      @error('estado')<small class="error-campo">{{ $message }}</small>@enderror
    </div>
  </div>

  <div class="acciones-form">
    <button class="btn btn-primario" type="submit">{{ $editando ? 'Guardar cambios' : 'Crear servicio' }}</button>
    <a class="btn btn-contorno-azul" href="{{ route('admin.servicios.index') }}">Cancelar</a>
  </div>
</form>
