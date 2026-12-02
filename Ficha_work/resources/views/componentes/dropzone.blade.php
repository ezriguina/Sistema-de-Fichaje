{{--
    Zona de arrastrar y soltar para subir un archivo (con vista previa).
    La logica esta en public/js/worktrack.js y los estilos en worktrack.css.

    Uso:
        @include('componentes.dropzone', [
            'name'     => 'foto_perfil',                       // nombre del campo (obligatorio)
            'label'    => 'Foto de empleado',                  // etiqueta
            'required' => true,                                // (opcional) por defecto false
            'maxMb'    => 2,                                   // (opcional) tamaño maximo, por defecto 2
            'accept'   => 'image/jpeg,image/png,image/webp',   // (opcional) tipos permitidos
            'hint'     => 'JPG, PNG o WebP · máx. 2 MB',       // (opcional) texto de ayuda
        ])

    IMPORTANTE: el <form> debe llevar enctype="multipart/form-data".
    Validacion en servidor (Laravel): 'foto_perfil' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048']
--}}

@php
    $dzId = $id ?? $name;
    $dzAccept = $accept ?? 'image/jpeg,image/png,image/webp';
    $dzMax = $maxMb ?? 2;
    $dzRequired = $required ?? false;
    $dzHint = $hint ?? 'JPG, PNG o WebP · máx. ' . $dzMax . ' MB';
@endphp

<div class="mb-3">
    <label for="{{ $dzId }}" class="form-label">{{ $label ?? 'Archivo' }}@if ($dzRequired) <span class="text-danger" aria-hidden="true">*</span>@endif</label>

    <div class="dropzone @error($name) is-invalid @enderror" data-dropzone data-max-mb="{{ $dzMax }}" data-accept="{{ $dzAccept }}">

        {{-- El input real queda accesible por teclado (Tab + Enter/Espacio) --}}
        <input type="file" id="{{ $dzId }}" name="{{ $name }}" accept="{{ $dzAccept }}"
            class="dropzone-input" @if ($dzRequired) required @endif
            aria-describedby="{{ $dzId }}-hint {{ $dzId }}-error">

        {{-- Estado vacio --}}
        <label for="{{ $dzId }}" class="dropzone-prompt" data-dz-prompt>
            <span class="dropzone-icon" aria-hidden="true"><i class="bi bi-cloud-arrow-up"></i></span>
            <span class="dropzone-title">Arrastra tu archivo aquí</span>
            <span class="dropzone-sub">o <span class="dropzone-link">haz clic para elegirlo</span></span>
        </label>

        {{-- Estado con archivo: vista previa --}}
        <div class="dropzone-preview" data-dz-preview hidden>
            <img src="" alt="Vista previa del archivo seleccionado" class="dropzone-thumb" data-dz-thumb>
            <div class="dropzone-file">
                <div class="dropzone-name" data-dz-name></div>
                <div class="dropzone-size" data-dz-size></div>
            </div>
            <button type="button" class="btn btn-light btn-icon border" data-dz-remove aria-label="Quitar archivo">
                <i class="bi bi-trash" aria-hidden="true"></i>
            </button>
        </div>
    </div>

    <div class="form-text" id="{{ $dzId }}-hint">{{ $dzHint }}</div>

    {{-- Errores: del servidor (Laravel) o del navegador (JS) --}}
    <div class="dropzone-error" id="{{ $dzId }}-error" data-dz-error role="alert" aria-live="polite">
        @error($name){{ $message }}@enderror
    </div>
</div>
