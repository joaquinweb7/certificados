@extends('main-1.layouts.app')

@push('styles')
@Vite('resources/src/assets/css/light/apps/ecommerce-create.css')
@Vite('resources/src/assets/css/dark/apps/ecommerce-create.css')
@Vite('resources/src/assets/css/dark/elements/alert.css')
@Vite('resources/src/assets/css/light/elements/alert.css')
@endpush

@section('content')
@include('main-1.components.error')

<div class="container">
    <div class="row justify-content-center">
        <div class="col-xxl-9 col-xl-10 col-lg-11">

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
                <strong id="type-strong">ÉXITO</strong>
                <span id="remaining-span">{{ session('success')}}</span> 
                <span id="remaining-span">{{ session('total') }}</span> 
            </div> 
            @endif 
            
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-upload me-2"></i>
                        Cargar Carnets desde Excel
                    </h3>
                </div>
                <div class="card-body">

                    <div class="alert alert-info mb-4">
                        <h6 class="alert-heading">
                            <i class="fas fa-info-circle me-2"></i>
                            Instrucciones para la carga masiva
                        </h6>
                        <ul class="mb-0">
                            <li>Formatos: .xlsx, .xls (máx. 10MB)</li>
                            <li>Primera fila con encabezados</li>
                            <li>Columnas requeridas: Nombres, Apellidos, CI, Código, Emisión, Caducidad, Carrera, Semestre</li>
                            <li>Observación (opcional)</li>
                        </ul>
                    </div>

                    <div class="alert alert-warning mb-4">
                        <h6 class="alert-heading">
                            <i class="fas fa-download me-2"></i>
                            Descargar plantilla de ejemplo
                        </h6>
                        <p class="mb-2">Descarga la plantilla para asegurar formato correcto:</p>
                        <a href="#" class="btn btn-sm btn-warning" onclick="descargarPlantilla()">
                            <i class="fas fa-file-excel me-1"></i>
                            Descargar Plantilla Excel
                        </a>
                    </div>

                    <form action="{{ route('carnets.subir') }}" method="POST" enctype="multipart/form-data" id="uploadForm">
                        @csrf

                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="excel_file" class="form-label">Archivo Excel *</label>
                                    <input type="file"
                                           class="form-control @error('excel_file') is-invalid @enderror"
                                           id="excel_file"
                                           name="excel_file"
                                           accept=".xlsx,.xls"
                                           required>
                                    @error('excel_file')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="row">
                                    {{-- <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="estado_default" class="form-label">Estado por defecto</label>
                                            <select class="form-select" id="estado_default" name="estado_default">
                                                <option value="activo">Activo</option>
                                                <option value="inactivo">Inactivo</option>
                                                <option value="suspendido">Suspendido</option>
                                            </select>
                                        </div>
                                    </div> --}}
                                    {{-- <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Opciones de carga</label>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="validar_datos" name="validar_datos" checked>
                                                <label class="form-check-label" for="validar_datos">
                                                    Validar datos antes de importar
                                                </label>
                                            </div>
                                        </div>
                                    </div> --}}
                                </div>
                            </div>

                            <div class="col-md-4"></div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="d-flex justify-content-between">
                                    <a href="{{ route('carnets.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left me-2"></i>
                                        Volver
                                    </a>
                                    <div>
                                        <!-- Puedes quitar 'disabled' o dejarlo; el script lo habilita al elegir archivo -->
                                        <button type="submit" class="btn btn-success" id="uploadBtn" disabled>
                                            <i class="fas fa-upload me-2"></i>
                                            Cargar Carnets
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Habilitar el botón cuando haya un archivo válido
document.addEventListener('DOMContentLoaded', function () {
    const fileInput = document.getElementById('excel_file');
    const uploadBtn = document.getElementById('uploadBtn');
    const form = document.getElementById('uploadForm');

    function validarYToggleBoton(file) {
        if (!file) { uploadBtn.disabled = true; return; }

        const nombreOk = file.name.toLowerCase().endsWith('.xlsx') || file.name.toLowerCase().endsWith('.xls');
        const sizeOk = file.size <= 10 * 1024 * 1024; // 10MB

        if (nombreOk && sizeOk) {
            uploadBtn.disabled = false;
        } else {
            uploadBtn.disabled = true;
            alert('Archivo inválido o demasiado grande (máx 10MB).');
            fileInput.value = '';
        }
    }

    fileInput.addEventListener('change', (e) => {
        validarYToggleBoton(e.target.files[0]);
    });

    // Evitar envío sin archivo (por si quitan el required en el HTML)
    form.addEventListener('submit', function (e) {
        if (!fileInput.files || fileInput.files.length === 0) {
            e.preventDefault();
            alert('Por favor selecciona un archivo Excel antes de continuar.');
        } else {
            const submitBtn = document.getElementById('uploadBtn');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Procesando...';
        }
    });
});

// Descargar plantilla CSV simple
function descargarPlantilla() {
    const link = document.createElement("a");
    const url = '{{ route('carnets.descargar.plantilla')}}'
    link.href = url;
    link.download = "plantilla_carnets.csv";
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    URL.revokeObjectURL(url);
}
</script>
@endpush
