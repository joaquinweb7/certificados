@extends('main-1.layouts.app')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
@endpush

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Enviar Email de Prueba</h4>
                </div>
                <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nombre" class="form-label">Nombre <span class="text-danger">* </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    <input type="text" class="form-control" id="nombre" name="nombre"
                                        placeholder="Nombre" value="{{ old('nombre') }}">
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="curso" class="form-label">Curso <span class="text-danger">* </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-book"></i></span>
                                    <input type="text" class="form-control" id="curso" name="curso" placeholder="Curso"
                                        value="{{ old('curso') }}">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="codigo" class="form-label">Código <span class="text-danger">* </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-barcode"></i></span>
                                    <input type="text" class="form-control" id="codigo" name="codigo"
                                        placeholder="Código" value="{{ old('codigo') }}">
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Correo electrónico <span class="text-danger">* </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                    <input type="text" class="form-control" id="correo" placeholder="email@ejemplo.com" value="{{ old('email') }}">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="certificado" class="form-label">Certificado <span class="text-danger">* </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-certificate"></i></span>
                                    <x-tagify :plantillas='$plantillas' class="form-control" />
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <button type="submit"
                                    class="btn btn-primary _effect--ripple waves-effect waves-light d-flex align-items-center justify-content-center"
                                    id="btnTestEmail">
                                    <div hidden id="loader" class="spinner-border text-white spinner-border-sm me-2"></div>
                                    <span class="text-center" id="btnText">Enviar correo de prueba <span class="text-danger">* </span>
                                </button>
                            </div>
                        </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('plugins/jquery.3.7.1.js') }}"></script>
<script>
    function showToast($message, $name, $type) {
        const isDarkMode = JSON.parse(localStorage.getItem("theme")).settings.layout.darkMode;
        Swal.fire({
            toast: true,
            position: "top-end",
            icon: $type,
            title: $message + ": " + $name,
            showConfirmButton: false,
            showCloseButton: true, // Habilita el botón de cerrar
            timer: 3000,
            timerProgressBar: true, // Barra de progreso visible
            background: isDarkMode ? "#333" : "#fff", // Fondo oscuro en modo oscuro
            color: isDarkMode ? "#fff" : "#000", // Texto claro en modo oscuro
            progressSteps: 5, // Aumenta el número de pasos en la barra de progreso
        });
    }

    $('#btnTestEmail').on('click', function() {
        // Validar campos
        var nombre = $('#nombre').val();
        var curso = $('#curso').val();
        var codigo = $('#codigo').val();
        var email = $('#correo').val();
        var certificado = $('#certificado').val();
        if (!nombre) {
            showToast('El campo Nombre es obligatorio', '', 'error');
            return;
        }
        if (!curso) {
            showToast('El campo Curso es obligatorio', '', 'error');
            return;
        }
        if (!codigo) {
            showToast('El campo Codigo es obligatorio', '', 'error');
            return;
        }
        if (!email) {
            showToast('El campo Email es obligatorio', '', 'error');
            return;
        }
        if(!certificado){
            showToast('El campo certificado no ha sido seleccionado', '','error')
            return;
        }

        var $button = $(this);
        // Realizar la solicitud AJAX si todos los campos son válidos
        $.ajax({
            url: "{{ route('certificados.smtp.email-test') }}",
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                nombre: nombre,
                curso: curso,
                codigo: codigo,
                email: email,
                certificado: certificado
            },
            beforeSend: function() {
                // Deshabilitar el botón y mostrar el loader
                $button.find('#loader').removeAttr('hidden'); // Muestra el loader
                $button.find('#loader').css('display', 'inline-block'); // Asegura que el loader tenga display inline-block
                $button.find('span').attr('hidden', true); // Oculta el texto del botón
                $button.attr('disabled', true); // Deshabilita el botón
            },
            success: function(data) {
                $('#loader').hide(); // Oculta el loader
                showToast(data.message, '', data.type);
            },
            error: function() {
                showToast('Error al enviar el correo de prueba', '', 'error');
            },
            complete: function() {
                // Restaurar el estado inicial del botón
                $button.find('span').removeAttr('hidden'); // Muestra el texto del botón
                $button.find('#loader').attr('hidden', true); // Oculta el loader usando el atributo hidden
                $button.removeAttr('disabled'); // Habilita el botón nuevamente
            }

        });
    });
</script>

@endpush