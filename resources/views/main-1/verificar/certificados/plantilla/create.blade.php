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

<!-- Header Section with Instructions -->
<div class="container mb-4">
    <div class="row">
        <div class="col-12">
            <div class="alert alert-info" role="alert">
                <div class="d-flex">
                    <div class="me-3">
                        <i class="feather icon-info" style="font-size: 1.5rem;"></i>
                    </div>
                    <div>
                        <h5 class="alert-heading mb-2">📋 Instrucciones para crear una plantilla de certificado</h5>
                        <p class="mb-2">Sigue estos pasos para crear una nueva plantilla de certificado:</p>
                        <ol class="mb-0">
                            <li><strong>Nombre:</strong> Asigna un nombre descriptivo y único a tu plantilla</li>
                            <li><strong>Imagen de fondo:</strong> Sube una imagen PNG con dimensiones 2550x3300 píxeles para obtener la mejor calidad</li>
                            <li><strong>Verificación:</strong> Revisa la vista previa antes de guardar</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<form action="{{ route('certificados.plantilla.store') }}" method="POST" enctype="multipart/form-data" id="plantillaForm">
    @csrf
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
                                   value="{{ old('nombre') }}" required>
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
                                    Imagen de fondo del certificado <span class="text-danger">*</span>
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
                                            
                                        </div>
                                    </div>
                                </div>
                                
                                <input type="file" class="form-control-file @error('imagen') is-invalid @enderror" 
                                       name="imagen" id="imagen" accept="image/png"
                                       onchange="previewImage(event)" value="{{ old('imagen') }}" required>
                                
                                @error('imagen')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
    
                                <!-- Vista previa de la imagen -->
                                <div class="mt-3" id="imagePreviewContainer" style="display:none;">
                                    <div class="card">
                                        <div class="card-header">
                                            <h6 class="mb-0">
                                                <i class="feather icon-eye me-1"></i>
                                                Vista previa de la imagen
                                            </h6>
                                        </div>
                                        <div class="card-body text-center">
                                            <img id="imagePreview" class="img-fluid rounded" style="max-height: 400px; max-width: 100%;">
                                            <div class="mt-2">
                                                <span id="imageSize" class="badge bg-info"></span>
                                                <span id="imageDimensions" class="badge bg-secondary ms-1"></span>
                                            </div>
                                            <button class="btn btn-outline-danger btn-sm mt-2" onclick="removeImage()" type="button">
                                                <i class="feather icon-trash-2 me-1"></i>
                                                Eliminar imagen
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Validación de dimensiones -->
                                {{-- <div id="dimensionWarning" class="alert alert-warning mt-2" style="display:none;">
                                    <i class="feather icon-alert-triangle me-1"></i>
                                    <strong>Advertencia:</strong> La imagen no tiene las dimensiones recomendadas (2550x3300 píxeles). 
                                    Esto puede afectar la calidad del certificado final.
                                </div> --}}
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
                                                       value="{{ old('nombre_estudiante_x', 0) }}">
                                                @error('nombre_estudiante_x')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label for="nombre_estudiante_y" class="form-label">Coordenada Y</label>
                                                <input type="number" class="form-control @error('nombre_estudiante_y') is-invalid @enderror" 
                                                       id="nombre_estudiante_y" name="nombre_estudiante_y" 
                                                       placeholder="Ej: 1650" min="0" max="3300"
                                                       value="{{ old('nombre_estudiante_y', 90) }}">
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
                                                       value="{{ old('nombre_curso_x', 75) }}">
                                                @error('nombre_curso_x')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label for="nombre_curso_y" class="form-label">Coordenada Y</label>
                                                <input type="number" class="form-control @error('nombre_curso_y') is-invalid @enderror" 
                                                       id="nombre_curso_y" name="nombre_curso_y" 
                                                       placeholder="Ej: 1800" min="0" max="3300"
                                                       value="{{ old('nombre_curso_y', 123) }}">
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
                                                       value="{{ old('qr_x', 210) }}">
                                                @error('qr_x')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label for="qr_y" class="form-label">Coordenada Y</label>
                                                <input type="number" class="form-control @error('qr_y') is-invalid @enderror" 
                                                       id="qr_y" name="qr_y" 
                                                       placeholder="Ej: 3000" min="0" max="3300"
                                                       value="{{ old('qr_y', 14) }}">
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
                                                       value="{{ old('codigo_x', 210) }}">
                                                @error('codigo_x')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label for="codigo_y" class="form-label">Coordenada Y</label>
                                                <input type="number" class="form-control @error('codigo_y') is-invalid @enderror" 
                                                       id="codigo_y" name="codigo_y" 
                                                       placeholder="Ej: 3100" min="0" max="3300"
                                                       value="{{ old('codigo_y', 60) }}">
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
                            <button id="submitBtn" class="btn btn-success w-100" type="submit">
                                <i class="feather icon-save me-1"></i>
                                Crear plantilla de certificado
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
                
                // // Validar dimensiones
                // const warningDiv = document.getElementById('dimensionWarning');
                // if (img.width !== 2550 || img.height !== 3300) {
                //     warningDiv.style.display = 'block';
                // } else {
                //     warningDiv.style.display = 'none';
                // }
            };
            img.src = e.target.result;
        }
        reader.readAsDataURL(file);
    }

    function removeImage() {
        document.getElementById('imagen').value = '';
        document.getElementById('imagePreview').src = '';
        document.getElementById('imageSize').innerText = '';
        document.getElementById('imageDimensions').innerText = '';
        document.getElementById('imagePreviewContainer').style.display = 'none';
        // document.getElementById('dimensionWarning').style.display = 'none'; 
    }

    // Validación del formulario
    document.getElementById('plantillaForm').addEventListener('submit', function(e) {
        const nombre = document.getElementById('nombre').value.trim();
        const imagen = document.getElementById('imagen').files[0];
        
        if (!nombre) {
            e.preventDefault();
            alert('Por favor, ingresa un nombre para la plantilla.');
            document.getElementById('nombre').focus();
            return;
        }
        
        if (!imagen) {
            e.preventDefault();
            alert('Por favor, selecciona una imagen para la plantilla.');
            document.getElementById('imagen').focus();
            return;
        }
        
        // Mostrar indicador de carga
        const submitBtn = document.getElementById('submitBtn');
        submitBtn.innerHTML = '<i class="feather icon-loader me-1 fa-spin"></i> Creando plantilla...';
        submitBtn.disabled = true;
    });

    // Función para mostrar tooltips de ayuda
    document.addEventListener('DOMContentLoaded', function() {
        // Agregar tooltips a elementos de ayuda
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
@endpush