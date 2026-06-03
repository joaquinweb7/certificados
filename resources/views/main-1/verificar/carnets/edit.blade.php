@extends('main-1.layouts.app')

@push('styles')
@Vite('resources/src/assets/css/light/apps/ecommerce-create.css')
@Vite('resources/src/assets/css/dark/apps/ecommerce-create.css')
@Vite('resources/src/assets/css/dark/elements/alert.css')
@Vite('resources/src/assets/css/light/elements/alert.css')
@endpush

@section('content')
@include('main-1.components.error')

<form action="{{ route('carnets.update', $carnet->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xxl-9 col-xl-10 col-lg-11">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h3 class="card-title mb-0">
                            <i class="fas fa-plus me-2"></i>
                            Editar Carnet
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <!-- Información Personal -->
                            <div class="col-md-6">
                                <h5 class="mb-3">
                                    <i class="fas fa-user me-2"></i>
                                    Información Personal
                                </h5>

                                <div class="form-group mb-3">
                                    <label for="nombres" class="form-label">Nombres *</label>
                                    <input type="text" 
                                           class="form-control @error('nombres') is-invalid @enderror" 
                                           id="nombres" 
                                           name="nombres" 
                                           value="{{ old('nombres', $carnet->nombres) }}"
                                           placeholder="Ingrese los nombres...">
                                    @error('nombres')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="apellidos" class="form-label">Apellidos *</label>
                                    <input type="text" 
                                           class="form-control @error('apellidos') is-invalid @enderror" 
                                           id="apellidos" 
                                           name="apellidos" 
                                           value="{{ old('apellidos', $carnet->apellidos) }}"
                                           placeholder="Ingrese los apellidos...">
                                    @error('apellidos')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="cedula_identidad" class="form-label">Cédula de Identidad *</label>
                                    <input type="text" 
                                           class="form-control @error('cedula_identidad') is-invalid @enderror" 
                                           id="cedula_identidad" 
                                           name="cedula_identidad" 
                                           value="{{ old('cedula_identidad', $carnet->cedula_identidad) }}"
                                           placeholder="Ingrese la cédula de identidad...">
                                    @error('cedula_identidad')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                 <div class="form-group mb-3">
                                    <label for="carrera" class="form-label">Carrera *</label>
                                    <input type="text" 
                                           class="form-control @error('carrera') is-invalid @enderror" 
                                           id="carrera" 
                                           name="carrera" 
                                           value="{{ old('carrera', $carnet->carrera) }}"
                                           placeholder="Ingrese la carrera...">
                                    @error('carrera')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="estado" class="form-label">Estado</label>
                                    <select class="form-select @error('estado') is-invalid @enderror" id="estado" name="estado">
                                        <option value="vigente" {{ old('estado', $carnet->estado) == 'vigente' ? 'selected' : '' }}>Vigente</option>
                                        <option value="caducado" {{ old('estado', $carnet->estado) == 'caducado' ? 'selected' : '' }}>Caducado</option>
                                        <option value="suspendido" {{ old('estado', $carnet->estado) == 'suspendido' ? 'selected' : '' }}>Suspendido</option>
                                    </select>
                                    @error('estado')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Información del Carnet -->
                            <div class="col-md-6">
                                <h5 class="mb-3">
                                    <i class="fas fa-id-card me-2"></i>
                                    Información del Carnet
                                </h5>
                                
                                <div class="form-group mb-3">
                                    <label for="codigo_estudiante" class="form-label">Código Estudiante *</label>
                                    <input type="text" 
                                           class="form-control @error('codigo') is-invalid @enderror" 
                                           id="codigo_estudiante" 
                                           name="codigo_estudiante" 
                                           value="{{ old('codigo_estudiante', $carnet->codigo_estudiante) }}"
                                           placeholder="Código único del carnet">
                                    @error('codigo_estudiante')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                               
                                <div class="form-group mb-3">
                                    <label for="fecha_emision" class="form-label">Fecha Emisión *</label>
                                    <input type="date" 
                                           class="form-control @error('fecha_emision') is-invalid @enderror" 
                                           id="fecha_emision" 
                                           name="fecha_emision" 
                                           value="{{ old('fecha_emision', $carnet->fecha_emision) }}">
                                    @error('fecha_emision')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="fecha_caducidad" class="form-label">Fecha Caducidad *</label>
                                    <input type="date" 
                                           class="form-control @error('fecha_caducidad') is-invalid @enderror" 
                                           id="fecha_caducidad" 
                                           name="fecha_caducidad" 
                                           value="{{ old('fecha_caducidad', $carnet->fecha_caducidad) }}">
                                    @error('fecha_caducidad')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                               

                                <div class="form-group mb-3">
                                    <label for="semestre" class="form-label">Semestre *</label>
                                    <input type="text" 
                                           class="form-control @error('semestre') is-invalid @enderror" 
                                           id="semestre" 
                                           name="semestre" 
                                           value="{{ old('semestre', $carnet->semestre) }}"
                                           placeholder="Ingrese el semestre...">
                                    @error('semestre')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Información Adicional -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <h5 class="mb-3">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Información Adicional
                                </h5>
                                
                                <div class="form-group mb-3">
                                    <label for="observaciones" class="form-label">Observaciones</label>
                                    <textarea class="form-control @error('observaciones') is-invalid @enderror" 
                                              id="observaciones" 
                                              name="observaciones" 
                                              rows="3"
                                              placeholder="Observaciones adicionales sobre el carnet">{{ old('observaciones', $carnet->observaciones) }}</textarea>
                                    @error('observaciones')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Botones de Acción -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('carnets.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-times me-2"></i>
                                        Cancelar
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-2"></i>
                                        Actualizar Carnet
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

