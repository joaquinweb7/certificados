@extends('main-1.layouts.app')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
@endpush
@section('content')
    <div class="container-fluid py-2">
        <div class="row g-4">
             @if (session('success'))
            <div class="alert alert-light-success alert-dismissible fade show border-0 mb-4" role="alert" id="alert-div">
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"> <svg
            xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x close"
            data-bs-dismiss="alert">
            <line x1="18" y1="6" x2="6" y2="18"></line>
            <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg> </button> <strong id="type-strong">ÉXITO</strong>
            <span id="remaining-span">{{ session('success') }}</span>
            </div>
            @endif
            @if (session('error'))
            <div class="alert alert-light-danger alert-dismissible fade show border-0 mb-4" role="alert" id="alert-div">
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"> <svg
            xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x close"
            data-bs-dismiss="alert">
            <line x1="18" y1="6" x2="6" y2="18"></line>
            <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg> </button> <strong id="type-strong">ERROR</strong>
            <span id="remaining-span">{{ session('error') }}</span>
            </div>
            @endif
            <!-- Cargar archivo CSV -->
            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12">
                <div class="card h-100 shadow-sm">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="card-title mb-0 text-uppercase fw-bold">1. Cargar archivo <a href="{{ route('certificados.descargar.plantilla') }}" class="text-primary">(DESCARGAR PLANTILLA)</a></h5>
                            <i class="fas fa-upload fs-4 text-primary"></i>
                        </div>
                        <p class="card-text text-muted mb-3">Carga un archivo CSV con los datos de los certificados.</p>
                        <div class="form-group mb-3">
                            <input type="file" id="csv_file" accept=".csv, .xlsx, .xls" class="form-control" name="csv_file"
                                aria-label="Seleccionar archivo">
                        </div>
                        <div class="form-group mb-3">
                            <x-tagify :plantillas='$plantillas'/>
                        </div>
                        <div class="form-group mb-3">
                            <label for="curso" class="form-label fw-semibold">Curso</label>
                            <select id="curso" name="curso" class="form-select" aria-label="Seleccionar curso">
                                <option value="" selected disabled>Seleccione un curso</option>
                                @foreach($cursos as $curso)
                                    <option value="{{ $curso->id }}">{{ $curso->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button class="btn btn-primary w-100 " type="submit" id="btnSendCSV" data-bs-toggle="tooltip"
                            data-bs-placement="top" title="Cargar datos a la base de datos">
                            <i class="fas fa-database me-2"></i> Cargar a la base de datos
                        </button>
                    </div>
                </div>
            </div>
    
            <!-- Generar certificados en PDF -->
            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12">
                <div class="card h-100 shadow-sm">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="card-title mb-0 text-uppercase fw-bold">2. Generar certificados</h5>
                            <i class="fas fa-file-pdf fs-4 text-primary"></i>
                        </div>
                        <p class="card-text text-muted mb-4">Genera los certificados en formato PDF.</p>
                        <button class="btn btn-success mt-auto w-100" id="generate" data-bs-toggle="tooltip"
                            data-bs-placement="top" title="Generar certificados en PDF">
                            <i class="fas fa-file-export me-2"></i> Generar PDF
                        </button>
                    </div>
                </div>
            </div>
    
            <!-- Descargar certificados ZIP -->
            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12">
                <div class="card h-100 shadow-sm">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="card-title mb-0 text-uppercase fw-bold">3. Descargar ZIP</h5>
                            <i class="fas fa-file-archive fs-4 text-primary"></i>
                        </div>
                        <p class="card-text text-muted mb-4">Descarga todos los certificados en un archivo ZIP.</p>
                        <button class="btn btn-dark w-100 mt-auto" type="button" id="download" data-bs-toggle="tooltip" data-bs-placement="top"
                            title="Descargar PDF unificado">
                            <i class="fas fa-download me-2"></i> Descargar PDF
                        </button>
                    </div>
                </div>
            </div>

            <!-- Enviar certificados por correo -->
            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12">
                <div class="card h-100 shadow-sm">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="card-title mb-0 text-uppercase fw-bold">4. Enviar por correo</h5>
                            <i class="fas fa-envelope fs-4 text-primary"></i>
                        </div>
                        <p class="card-text text-muted mb-4">Envía los certificados por correo electrónico a los
                            destinatarios.</p>
                        <button class="btn btn-danger mt-auto w-100" type="submit" data-bs-toggle="tooltip" data-bs-placement="top"
                            title="Enviar certificados por correo" id="sendEmailBtn">
                            <div hidden id="loader" class="spinner-border text-white spinner-border-sm me-2"></div>
                            <span class="text-center" id="btnText"><i class="fas fa-paper-plane me-2"></i> Enviar Emails</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div  class="col-lg-12 layout-spacing">
        <div class="statbox widget box box-shadow">
            <div class="widget-header">
                <div class="row">
                    <div class="col-xl-12 col-md-12 col-sm-12 col-12">
                        <h4>ESTUDIANTES CARGADOS: </h4>
                    </div>
                </div>
            </div>
            <div class="widget-content widget-content-area text-center mt-0">

                <div id="toggleSection"  class="code-section-container mt-0">

                    <button class="btn toggle-code-snippet _effect--ripple waves-effect waves-light"><span>MOSTRAR</span> <svg
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="feather feather-chevron-down toggle-code-icon">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg></button>

                    <div class="code-section text-left">
                        <pre id="info-section">
                            --- Registros Cargados a DB ---
                        </pre>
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

    $('#sendEmailBtn').on('click', function(){
        $button = $(this);
        $.ajax({
            url: '{{ route('certificados.smtp.sendEmails') }}',
            type:'POST',
            data:{
                _token: '{{ csrf_token() }}'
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
                showToast(data.message, '',data.type);
            },
            error: function() {
                showToast('Revisa tu configuración SMTP', '', 'error')
            },
            complete: function() {
                // Restaurar el estado inicial del botón
                $button.find('span').removeAttr('hidden'); // Muestra el texto del botón
                $button.find('#loader').attr('hidden', true); // Oculta el loader usando el atributo hidden
                $button.removeAttr('disabled'); // Habilita el botón nuevamente
            }
        })
    })


    

    let currentBatchId = null;

    $('#btnSendCSV').on('click', function(e) {
        e.preventDefault();

        // Crear un objeto FormData
        var formData = new FormData();
        formData.append('_token', "{{ csrf_token() }}"); // Añadir el token CSRF
        formData.append('csv_file', $('#csv_file')[0].files[0])
        formData.append('certificado', $('#certificado').val())
        formData.append('curso', $('#curso').val())
        try {
            if ($('#csv_file')[0].files[0].name) {
            $.ajax({
                url: "{{ route('certificados.upload-csv') }}",
                type: "POST",
                data: formData,
                contentType: false, // Importante: No establezcas contentType cuando uses FormData
                processData: false, // Importante: Evita que jQuery procese los datos
                success: function(data) {
                    currentBatchId = data.batch_id;
                    showToast(data.message, $('#csv_file')[0].files[0].name, data.type);
                    $('#csv_file').val(''); // Vaciar el input de archivo
                    $('#toggleSection').addClass('show-code')
                    data.students.forEach(student => {
                        var text = `Se añadió la base de datos: ${student[1]}, ${student[2]}, ${student[5]}`;
                        setTimeout(() => {
                           $('#info-section').append($('<pre style="padding: 3px;" class="hljs-selector-tag">').text(text));
                        }, 1000)
                    });
                    
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    // Verificar si hay un mensaje en la respuesta JSON
                    if (jqXHR.responseJSON && jqXHR.responseJSON.message) {
                        // Mostrar el mensaje del servidor
                        showToast(jqXHR.responseJSON.message, '', 'error');
                    } else {
                        // Fallback si no hay un mensaje específico
                        showToast('Error con el servidor', '', 'error');
                    }
                }

            });
            } else {
                showToast('Seleccione un archivo CSV', '', 'error');
            }
        } catch (error) {
            showToast('Seleccione un archivo CSV', '', 'error');
        }
    });

    $('#generate').on('click', function(){
        if (!currentBatchId) {
            showToast('Primero debes cargar un archivo válido', '', 'error');
            return;
        }
        window.open("{{ route('certificados.generate') }}?batch_id=" + currentBatchId, '_blank');
    });
    
    $('#download').on('click', function (e) {
        if (!currentBatchId) {
            showToast('No hay documentos generados en esta sesión', '', 'error');
            return;
        }
        window.location.href = "{{ route('certificados.generate') }}?batch_id=" + currentBatchId;
    });
    error = '{{ session('error') }}'
    if (error) {
        showToast(error, '', 'error')
    } 

</script>

@endpush