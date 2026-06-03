<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title>Inicio de Sesión | Verificador</title>
    <link href="{{ asset('plugins/src/bootstrap/bootstrap.min.css') }}" rel="stylesheet">
    @Vite('resources/layouts/semi-dark-menu/css/light/loader.css')
    @Vite('resources/layouts/semi-dark-menu/css/dark/loader.css')
    @Vite('resources/src/assets/css/dark/elements/alert.css')
    @Vite('resources/src/assets/css/light/elements/alert.css')
    <script src="{{ asset('main-1/loader.js') }}"></script>
    <link rel="shortcut icon" href="{{ asset('main-1/logo.png') }}" type="image/x-icon">
</head>

<body class="d-flex justify-content-center align-items-center"
    style="height: 100vh; background-image: linear-gradient(to right bottom, #003687, #184ea4, #2a68c2, #3a83e0, #4a9fff);">

    <!-- BEGIN LOADER -->
    <div id="load_screen">
        <div class="loader">
            <div class="loader-content">
                <div class="spinner-grow align-self-center"></div>
            </div>
        </div>
    </div>
    <!-- END LOADER -->

    <!-- Contenedor principal para centrar todo -->
    <div class="text-center w-100">
        <!-- Título fuera del contenedor de inicio de sesión -->
        <img src="{{ asset('main-1/logo.png') }}"  class="d-inline-flex align-items-center rounded-circle" height="200" width="200" alt="avatar">
        
        <!-- Formulario de inicio de sesión -->
        <div class="bg-white rounded shadow p-4 mx-auto" style="max-width: 400px; width: 100%;">
           
            <h2 class="text-black text-center mb-3">INICIAR SESION</h2>
            <hr>
            <p class="text-muted text-center mb-4">Verificador de {{ config('app.name', 'VERIFICADOR SIEM') }}</p>

            <form action="{{ route('login') }}" method="POST">
                @if($errors->any())

                    @foreach ($errors->all() as $error)
                        <div class="alert alert-light-danger alert-dismissible fade show border-0 mb-4" role="alert"> <button type="button"
                                class="btn-close" data-bs-dismiss="alert" aria-label="Close"> <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="feather feather-x close" data-bs-dismiss="alert">
                                    <line x1="18" y1="6" x2="6" y2="18"></line>
                                    <line x1="6" y1="6" x2="18" y2="18"></line>
                                </svg></button> <strong>Error!</strong>
                            {{ $error }}
                        </div>
                    @endforeach
                @endif
                @csrf
                <div class="mb-3">
                    <label for="usuario" class="form-label text-start d-block">Usuario</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="feather feather-user">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                        </span>
                        <input name="usuario" type="text" class="form-control" id="usuario" placeholder="usuario123">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label text-start d-block">Contraseña</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="feather feather-key">
                                <path
                                    d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4">
                                </path>
                            </svg>
                        </span>
                        <input name="password" type="password" class="form-control" id="password"
                            placeholder="contraseña">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 mb-3">Iniciar sesión</button>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>