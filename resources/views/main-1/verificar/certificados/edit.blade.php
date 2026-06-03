@extends('main-1.layouts.app')

@push('styles')
@Vite('resources/src/assets/css/light/apps/ecommerce-create.css')
@Vite('resources/src/assets/css/dark/apps/ecommerce-create.css')
@Vite('resources/src/assets/css/dark/elements/alert.css')
@Vite('resources/src/assets/css/light/elements/alert.css')
@endpush

@section('content')

@include('main-1.components.error')
<form action="{{ route('certificados.update', ['certificado' => $certificado->id]) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xxl-9 col-xl-10 col-lg-11">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h3 class="card-title mb-0">Actualizar Certificado</h3>
                    </div>
                    <div class="card-body">
                        <form>
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label for="nombre" class="form-label">Nombre</label>
                                    <input type="text" class="form-control" id="nombre" name="nombre_estudiante"
                                        placeholder="Ingrese el nombre completo" value="{{ old('nombre_estudiante') ?? $certificado->nombre_estudiante }}">
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label for="curso" class="form-label">Curso</label>
                                    <select class="form-select" id="nombre_curso" name="nombre_curso" aria-label="Seleccionar curso">
                                        <option value="" disabled>Seleccione un curso</option>
                                        @foreach($cursos as $curso)
                                            <option value="{{ $curso->id }}" 
                                                {{ (old('nombre_curso') ?? $certificado->nombre_curso_id) == $curso->id ? 'selected' : '' }}>
                                                {{ $curso->nombre }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label for="carnet" class="form-label">Carnet</label>
                                    <input type="text" class="form-control" id="carnet" name="carnet"
                                        placeholder="Número de carnet" value="{{ old('carnet') ?? $certificado->carnet }}">
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" name="email"
                                        placeholder="ejemplo@dominio.com" value="{{ old('email') ?? $certificado->email }}">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label for="codigo" class="form-label">Código</label>
                                    <input type="text" class="form-control" id="codigo" name="codigo"
                                        placeholder="Código único del certificado" value="{{ old('codigo') ?? $certificado->codigo }}">
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label for="certificado" class="form-label">Certificado</label>
                                    <x-tagify :plantillas='$plantillas' value="{{ old('certificado') ?? $certificado->plantilla->nombre }}"/>
                                </div>
                            </div>

                            <div class="row mt-4">
                                <div class="col-md-6 offset-md-3">
                                    <button id="add-product"  class="btn btn-success w-100" type="submit">Actualizar certificado</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
@push('scripts')
<script>
    const isDarkMode = JSON.parse(localStorage.getItem('theme')).settings.layout.darkMode
</script>
@endpush