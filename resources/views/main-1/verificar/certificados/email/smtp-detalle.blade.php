@extends('main-1.layouts.app')

@push('styles')
<link rel="stylesheet" type="text/css" href="{{ asset('plugins/src/tagify/tagify.css') }}">
@Vite('resources/src/assets/css/light/scrollspyNav.css')
<link rel="stylesheet" type="text/css" href="{{ asset('plugins/css/light/tagify/custom-tagify.css') }}">
@Vite('resources/src/assets/css/light/scrollspyNav.css')
<link rel="stylesheet" type="text/css" href="{{ asset('plugins/css/dark/tagify/custom-tagify.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
@endpush

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Configuración SMTP</h4>
                </div>
                <div class="card-body">
                    <form id="smtp-form">
                        @csrf
                        <input type="hidden" name="id" id="smtp-id">

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="host" class="form-label">Host <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-server"></i></span>
                                    <input type="text" class="form-control" name="host" id="host" required>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="port" class="form-label">Puerto <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-plug"></i></span>
                                    <input type="text" class="form-control" name="port" id="port" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="username" class="form-label">Nombre de usuario <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    <input type="text" class="form-control" name="username" id="username" required>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label">Contraseña <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input type="password" class="form-control" name="password" id="password" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="encryption" class="form-label">Encriptación <span class="text-danger">Opcional</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-shield-alt"></i></span>
                                    <input type="text" class="form-control" name="encryption" id="encryption" required>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="from_address" class="form-label">Dirección de origen <span class="text-danger">* (como certificados@dominio.com)</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                    <input type="email" class="form-control" name="from_address" id="from_address"
                                        required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="from_name" class="form-label">Nombre de origen <span class="text-danger">* </span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user-tag"></i></span>
                                    <input type="text" class="form-control" name="from_name" id="from_name" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">
                                    <span class="spinner-border spinner-border-sm me-2 d-none" id="loader" role="status"
                                        aria-hidden="true"></span>
                                    <span id="btnText">Guardar configuración</span>
                                </button>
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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('plugins/jquery.3.7.1.js') }}"></script>
<script>
    function showToast($message, $name, $type) {
        const isDarkMode = JSON.parse(localStorage.getItem("theme")).settings.layout
        .darkMode;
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
</script>
<script>
    $(document).ready(function () {
        // Cargar los datos del registro si existen
        $.ajax({
            url: '{{ route('certificados.smtp.show') }}',
            method: 'GET',
            success: function (data) {
                if (data) {
                    // Si existen datos, rellenamos el formulario
                    $('#smtp-id').val(data.id);
                    $('#host').val(data.host);
                    $('#port').val(data.port);
                    $('#username').val(data.username);
                    $('#password').val(data.password);
                    $('#encryption').val(data.encryption);
                    $('#from_address').val(data.from_address);
                    $('#from_name').val(data.from_name);
                    showToast("Datos cargados", "SMTP", "success");
                }
            }
        });

        // Enviar el formulario
        $('#smtp-form').on('submit', function (e) {
            e.preventDefault();

            $.ajax({
                url: '{{ route('certificados.smtp.update') }}',
                method: 'POST',
                data: $(this).serialize(),
                success: function (response) {
                    showToast(response.message, "SMTP", "success");
                },
                error: function (xhr, status, error) {
                    alert('Hubo un error al guardar los datos');
                }
            });
        });
    });
</script>

@endpush