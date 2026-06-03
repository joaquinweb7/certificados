@extends('main-1.layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('plugins/src/filepond/filepond.min.css') }}">
<link rel="stylesheet" href="{{ asset('plugins/src/filepond/FilePondPluginImagePreview.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('plugins/src/tagify/tagify.css') }}">

@Vite('resources/src/assets/css/light/forms/switches.css')
<link rel="stylesheet" type="text/css" href="{{ asset('plugins/css/light/editors/quill/quill.snow.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('plugins/css/light/tagify/custom-tagify.css') }}">
<link href="{{ asset('plugins/css/light/filepond/custom-filepond.css') }}" rel="stylesheet" type="text/css" />

@Vite('resources/src/assets/css/dark/forms/switches.css')
<link rel="stylesheet" type="text/css" href="{{ asset('plugins/css/dark/editors/quill/quill.snow.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('plugins/css/dark/tagify/custom-tagify.css') }}">
<link href="{{ asset('plugins/css/dark/filepond/custom-filepond.css') }}" rel="stylesheet" type="text/css" />
@Vite('resources/src/assets/css/light/apps/ecommerce-create.css')
@Vite('resources/src/assets/css/dark/apps/ecommerce-create.css')
@Vite('resources/src/assets/css/dark/elements/alert.css')
@Vite('resources/src/assets/css/light/elements/alert.css')
@endpush

@section('content')

@include('main-1.components.error')
@if (session('success'))
    <div class="alert alert-light-success alert-dismissible fade show border-0 mb-4" role="alert" id="alert-div">
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                class="feather feather-x close" data-bs-dismiss="alert">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </button>
        <strong id="type-strong">ÉXITO</strong> <span id="remaining-span">{{ session('success') }}</span>
    </div>
@endif
<!-- Header Section with Instructions -->
<div class="container mb-4">
    <div class="row">
        <div class="col-12">
            <div class="alert alert-warning" role="alert">
                <div class="d-flex">
                    <div class="me-3">
                        <i class="feather icon-edit" style="font-size: 1.5rem;"></i>
                    </div>
                    <div>
                        <h5 class="alert-heading mb-2">✏️ Editando plantilla de certificado</h5>
                        <p class="mb-2">Estás editando la plantilla: <strong>"{{ $plantilla->nombre }}"</strong></p>
                        <p class="mb-0">Modifica los campos que necesites y guarda los cambios:</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<form action="{{ route('certificados.plantilla.update', $plantilla->id) }}" method="POST" enctype="multipart/form-data" id="plantillaForm">
    @csrf
    @method('PUT')
    <div class="container">
        <div class="row">
            <div class="col-xxl-9 col-xl-12 col-lg-12 col-md-12 col-sm-12">
                <div class="widget-content widget-content-area ecommerce-create-section">
    
                    <!-- Input para Nombre -->
                    <div class="row mb-4">
                        <div class="col-sm-12">
                            <label for="nombre" class="form-label">
                                <i class="feather icon-tag me-1"></i>
                                Nombre de la plantilla <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control @error('nombre') is-invalid @enderror" 
                                   id="nombre" name="nombre" placeholder="Ej: Certificado de Participación 2025"
                                   value="{{ old('nombre', $plantilla->nombre) }}" required>
                            @error('nombre')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                <i class="feather icon-help-circle me-1"></i>
                                Usa un nombre descriptivo que identifique fácilmente esta plantilla
                            </div>
                        </div>
                    </div>
    
                    <!-- Sección de Carga de Imagen -->
                    <div class="container mt-4" id="multimedia">
                        <div class="row">
                            <div class="col-md-8 form-group">
                                <label for="imagen" class="form-label">
                                    <i class="feather icon-image me-1"></i>
                                    Imagen de fondo del certificado
                                </label>
                                
                                <!-- Card con instrucciones de imagen -->
                                <div class="card border-info mb-3">
                                    <div class="card-body">
                                        <h6 class="card-title text-info">
                                            <i class="feather icon-info me-1"></i>
                                            Especificaciones de la imagen
                                        </h6>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <ul class="list-unstyled mb-0">
                                                    <li><i class="feather icon-check-circle text-success me-1"></i> Formato: PNG</li>
                                                    <li><i class="feather icon-check-circle text-success me-1"></i> Dimensiones: 2550 x 3300 píxeles</li>
                                                    <li><i class="feather icon-check-circle text-success me-1"></i> Tamaño máximo: 10 MB</li>
                                                </ul>
                                            </div>
                                            <div class="col-md-6">
                                                <ul class="list-unstyled mb-0">
                                                    <li><i class="feather icon-info text-info me-1"></i> Deja vacío para mantener la imagen actual</li>
                                                    <li><i class="feather icon-info text-info me-1"></i> Solo se actualizará si seleccionas una nueva imagen</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <input type="file" class="form-control-file @error('imagen') is-invalid @enderror" 
                                       name="imagen" id="imagen" accept="image/png"
                                       onchange="previewImage(event)">
                                
                                @error('imagen')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
    
                                <!-- Vista previa de la imagen actual -->
                                <div class="mt-3" id="currentImageContainer">
                                    <div class="card">
                                        <div class="card-header">
                                            <h6 class="mb-0">
                                                <i class="feather icon-image me-1"></i>
                                                Imagen actual de la plantilla
                                            </h6>
                                        </div>
                                        <div class="card-body text-center">
                                            <img id="currentImage" class="img-fluid rounded" 
                                                 src="{{ asset('storage/'.$plantilla->imagen) }}" 
                                                 style="max-height: 400px; max-width: 100%;"
                                                 onload="loadCurrentImageInfo(this)"
                                                 onerror="document.getElementById('currentImageDimensions').innerText = 'Error al cargar imagen';">
                                            <div class="mt-2">
                                                <span class="badge bg-success">Imagen actual</span>
                                                @if($imageInfo)
                                                    <span class="badge bg-info ms-1">Tamaño: {{ number_format($imageInfo['fileSize'] / (1024 * 1024), 2) }} MB</span>
                                                @endif
                                                <span id="currentImageDimensions" class="badge bg-secondary ms-1">Cargando dimensiones...</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Vista previa de la nueva imagen -->
                                <div class="mt-3" id="imagePreviewContainer" style="display:none;">
                                    <div class="card border-warning">
                                        <div class="card-header bg-warning text-dark">
                                            <h6 class="mb-0">
                                                <i class="feather icon-eye me-1"></i>
                                                Vista previa de la nueva imagen
                                            </h6>
                                        </div>
                                        <div class="card-body text-center">
                                            <img id="imagePreview" class="img-fluid rounded" style="max-height: 400px; max-width: 100%;">
                                            <div class="mt-2">
                                                <span id="imageSize" class="badge bg-info"></span>
                                                <span id="imageDimensions" class="badge bg-secondary ms-1"></span>
                                            </div>
                                            <button class="btn btn-outline-danger btn-sm mt-2" onclick="removeNewImage()" type="button">
                                                <i class="feather icon-trash-2 me-1"></i>
                                                Cancelar nueva imagen
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Panel de ayuda -->
                            <div class="col-md-4">
                                <div class="card border-primary">
                                    <div class="card-header bg-primary text-white">
                                        <h6 class="mb-0">
                                            <i class="feather icon-help-circle me-1"></i>
                                            Información de edición
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <ul class="list-unstyled mb-0">
                                            <li class="mb-2">
                                                <i class="feather icon-check text-success me-1"></i>
                                                Puedes cambiar el nombre
                                            </li>
                                            <li class="mb-2">
                                                <i class="feather icon-check text-success me-1"></i>
                                                La imagen es opcional
                                            </li>
                                            <li class="mb-2">
                                                <i class="feather icon-check text-success me-1"></i>
                                                Solo se actualiza si cambias la imagen
                                            </li>
                                            <li class="mb-2">
                                                <i class="feather icon-check text-success me-1"></i>
                                                Revisa la vista previa antes de guardar
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sección de Configuración de Coordenadas -->
                    <div class="container mt-4">
                        <div class="row">
                            <div class="col-12">
                                <div class="card border-primary">
                                    <div class="card-header bg-primary text-white">
                                        <h6 class="mb-0">
                                            <i class="feather icon-map-pin me-1"></i>
                                            Configuración de Posiciones en el Certificado
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="alert alert-info" role="alert">
                                            <i class="feather icon-info me-1"></i>
                                            <strong>Nota:</strong> Las coordenadas son opcionales. Si no las configuras, se usarán valores por defecto.
                                            Las coordenadas se miden en píxeles desde la esquina superior izquierda de la imagen.
                                        </div>
                                        
                                        <!-- Nombre del Estudiante -->
                                        <div class="row mb-3">
                                            <div class="col-12">
                                                <h6 class="text-primary">
                                                    <i class="feather icon-user me-1"></i>
                                                    Posición del Nombre del Estudiante
                                                </h6>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="nombre_estudiante_x" class="form-label">Coordenada X</label>
                                                <input type="number" class="form-control @error('nombre_estudiante_x') is-invalid @enderror" 
                                                       id="nombre_estudiante_x" name="nombre_estudiante_x" 
                                                       placeholder="Ej: 1275" min="0" max="2550"
                                                       value="{{ old('nombre_estudiante_x', $plantilla->nombre_estudiante_x) }}">
                                                @error('nombre_estudiante_x')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label for="nombre_estudiante_y" class="form-label">Coordenada Y</label>
                                                <input type="number" class="form-control @error('nombre_estudiante_y') is-invalid @enderror" 
                                                       id="nombre_estudiante_y" name="nombre_estudiante_y" 
                                                       placeholder="Ej: 1650" min="0" max="3300"
                                                       value="{{ old('nombre_estudiante_y', $plantilla->nombre_estudiante_y) }}">
                                                @error('nombre_estudiante_y')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <!-- Nombre del Curso -->
                                        <div class="row mb-3">
                                            <div class="col-12">
                                                <h6 class="text-primary">
                                                    <i class="feather icon-book me-1"></i>
                                                    Posición del Nombre del Curso
                                                </h6>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="nombre_curso_x" class="form-label">Coordenada X</label>
                                                <input type="number" class="form-control @error('nombre_curso_x') is-invalid @enderror" 
                                                       id="nombre_curso_x" name="nombre_curso_x" 
                                                       placeholder="Ej: 1275" min="0" max="2550"
                                                       value="{{ old('nombre_curso_x', $plantilla->nombre_curso_x) }}">
                                                @error('nombre_curso_x')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label for="nombre_curso_y" class="form-label">Coordenada Y</label>
                                                <input type="number" class="form-control @error('nombre_curso_y') is-invalid @enderror" 
                                                       id="nombre_curso_y" name="nombre_curso_y" 
                                                       placeholder="Ej: 1800" min="0" max="3300"
                                                       value="{{ old('nombre_curso_y', $plantilla->nombre_curso_y) }}">
                                                @error('nombre_curso_y')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <!-- Código QR -->
                                        <div class="row mb-3">
                                            <div class="col-12">
                                                <h6 class="text-primary">
                                                    <i class="feather icon-qr-code me-1"></i>
                                                    Posición del Código QR
                                                </h6>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="qr_x" class="form-label">Coordenada X</label>
                                                <input type="number" class="form-control @error('qr_x') is-invalid @enderror" 
                                                       id="qr_x" name="qr_x" 
                                                       placeholder="Ej: 2200" min="0" max="2550"
                                                       value="{{ old('qr_x', $plantilla->qr_x) }}">
                                                @error('qr_x')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label for="qr_y" class="form-label">Coordenada Y</label>
                                                <input type="number" class="form-control @error('qr_y') is-invalid @enderror" 
                                                       id="qr_y" name="qr_y" 
                                                       placeholder="Ej: 3000" min="0" max="3300"
                                                       value="{{ old('qr_y', $plantilla->qr_y) }}">
                                                @error('qr_y')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <!-- Código de Verificación -->
                                        <div class="row mb-3">
                                            <div class="col-12">
                                                <h6 class="text-primary">
                                                    <i class="feather icon-hash me-1"></i>
                                                    Posición del Código de Verificación
                                                </h6>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="codigo_x" class="form-label">Coordenada X</label>
                                                <input type="number" class="form-control @error('codigo_x') is-invalid @enderror" 
                                                       id="codigo_x" name="codigo_x" 
                                                       placeholder="Ej: 1275" min="0" max="2550"
                                                       value="{{ old('codigo_x', $plantilla->codigo_x) }}">
                                                @error('codigo_x')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label for="codigo_y" class="form-label">Coordenada Y</label>
                                                <input type="number" class="form-control @error('codigo_y') is-invalid @enderror" 
                                                       id="codigo_y" name="codigo_y" 
                                                       placeholder="Ej: 3100" min="0" max="3300"
                                                       value="{{ old('codigo_y', $plantilla->codigo_y) }}">
                                                @error('codigo_y')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
    
                    <!-- Botón de Acción -->
                    <div class="row my-4">
                        <div class="col-sm-12 col-md-6">
                            <button id="submitBtn" class="btn btn-primary w-100" type="submit">
                                <i class="feather icon-save me-1"></i>
                                Actualizar plantilla
                            </button>
                        </div>
                        <div class="col-sm-12 col-md-6">
                            <a href="{{ route('certificados.plantilla.index') }}" class="btn btn-outline-secondary w-100">
                                <i class="feather icon-arrow-left me-1"></i>
                                Cancelar y volver
                            </a>
                        </div>
                    </div>
    
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    const isDarkMode = JSON.parse(localStorage.getItem('theme')).settings.layout.darkMode;
    
    // Función mejorada para previsualizar imagen
    function previewImage(event) {
        const file = event.target.files[0];
        const reader = new FileReader();
        
        if (!file) return;
        
        // Validar tipo de archivo
        if (!file.type.includes('png')) {
            alert('Por favor, selecciona solo archivos PNG.');
            event.target.value = '';
            return;
        }
        
        // Validar tamaño (10MB máximo)
        if (file.size > 10 * 1024 * 1024) {
            alert('El archivo es demasiado grande. El tamaño máximo es 10MB.');
            event.target.value = '';
            return;
        }
        
        reader.onload = function (e) {
            const img = new Image();
            img.onload = function() {
                document.getElementById('imagePreview').src = e.target.result;
                document.getElementById('imageSize').innerText = `Tamaño: ${(file.size / (1024 * 1024)).toFixed(2)} MB`;
                document.getElementById('imageDimensions').innerText = `${img.width} x ${img.height} px`;
                document.getElementById('imagePreviewContainer').style.display = 'block';
                
                // Ocultar la imagen actual cuando se selecciona una nueva
                document.getElementById('currentImageContainer').style.display = 'none';
            };
            img.src = e.target.result;
        }
        reader.readAsDataURL(file);
    }

    function removeNewImage() {
        document.getElementById('imagen').value = '';
        document.getElementById('imagePreview').src = '';
        document.getElementById('imageSize').innerText = '';
        document.getElementById('imageDimensions').innerText = '';
        document.getElementById('imagePreviewContainer').style.display = 'none';
        
        // Mostrar la imagen actual nuevamente
        document.getElementById('currentImageContainer').style.display = 'block';
    }

    // Validación del formulario
    document.getElementById('plantillaForm').addEventListener('submit', function(e) {
        const nombre = document.getElementById('nombre').value.trim();
        
        if (!nombre) {
            e.preventDefault();
            alert('Por favor, ingresa un nombre para la plantilla.');
            document.getElementById('nombre').focus();
            return;
        }
        
        // Mostrar indicador de carga
        const submitBtn = document.getElementById('submitBtn');
        submitBtn.innerHTML = '<i class="feather icon-loader me-1 fa-spin"></i> Actualizando plantilla...';
        submitBtn.disabled = true;
    });

    // Función para cargar información de la imagen actual
    function loadCurrentImageInfo(imgElement) {
        // Verificar si la imagen ya está cargada
        if (imgElement.complete && imgElement.naturalWidth > 0) {
            const width = imgElement.naturalWidth;
            const height = imgElement.naturalHeight;
            document.getElementById('currentImageDimensions').innerText = `${width} x ${height} px`;
        } else {
            // Si la imagen no está cargada, esperar a que se cargue
            imgElement.onload = function() {
                const width = this.naturalWidth;
                const height = this.naturalHeight;
                document.getElementById('currentImageDimensions').innerText = `${width} x ${height} px`;
            };
        }
    }

    // Función para mostrar tooltips de ayuda
    document.addEventListener('DOMContentLoaded', function() {
        // Agregar tooltips a elementos de ayuda
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
        
        // Cargar dimensiones de la imagen actual si no se han cargado
        const currentImage = document.getElementById('currentImage');
        if (currentImage) {
            setTimeout(function() {
                loadCurrentImageInfo(currentImage);
            }, 500); // Esperar 500ms para asegurar que la imagen esté cargada
        }
    });
</script>
@endpush