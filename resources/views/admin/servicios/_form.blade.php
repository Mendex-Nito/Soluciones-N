@php $editando = $servicio->exists; @endphp

<form class="formulario" method="POST"
      action="{{ $editando ? route('admin.servicios.update', $servicio) : route('admin.servicios.store') }}"
      enctype="multipart/form-data">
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

  <div class="campo">
    <label for="imagen">Foto del servicio</label>
    @if ($editando && $servicio->imagen_url)
      <img class="foto-actual" src="{{ $servicio->imagen_url }}" alt="Foto actual del servicio">
    @endif
    <img id="vista-previa" class="foto-actual" alt="Vista previa de la foto nueva" hidden>
    <input id="imagen" name="imagen" type="file" accept="image/jpeg,image/png,image/webp" @unless ($editando) required @endunless>
    <small class="ayuda">JPG, PNG o WebP, máximo 2 MB.@if ($editando) Déjalo vacío para conservar la foto actual.@endif</small>
    @error('imagen')<small class="error-campo">{{ $message }}</small>@enderror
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

<script>
  // Vista previa de la foto elegida antes de guardar
  document.getElementById('imagen').addEventListener('change', (e) => {
    const archivo = e.target.files[0];
    const vista = document.getElementById('vista-previa');
    if (!archivo) { vista.hidden = true; return; }
    vista.src = URL.createObjectURL(archivo);
    vista.hidden = false;
  });
</script>
