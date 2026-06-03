<div class="sidebar-wrapper sidebar-theme">
            <nav id="sidebar">
                <div class="navbar-nav theme-brand flex-row  text-center">
                    <div class="nav-logo">
                        <div class="nav-item theme-logo">
                            <a href="#">
                                <img src="{{ asset('main-1/logo2.png') }}" class="navbar-logo" alt="logo">
                            </a>
                        </div>
                        <div class="nav-item theme-text">
                            <a href="#" class="nav-link"> VERIFICADOR </a>
                        </div>
                    </div>
                    <div class="nav-item sidebar-toggle">
                        <div class="btn-toggle sidebarCollapse">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevrons-left"><polyline points="11 17 6 12 11 7"></polyline><polyline points="18 17 13 12 18 7"></polyline></svg>
                        </div>
                    </div>
                </div>

                <div class="profile-info">
                    <div class="user-info px-3" >
                        <div class="profile-img">
                           <a href="{{ url('certificado') }}" target="_blank"> <img src="{{ asset('main-1/logo.png') }}" alt="avatar"></a>
                        </div>
                        <div class="profile-content">
                            <h6 class="" style="color: #e0e6ed">@auth {{ Auth::user()->name }}@endauth</h6>
                            <p class="" style="color: #888ea8">{{ config('app.name', 'ITECNOBA') }}</p>
                        </div>
                    </div>
                </div>

                <div class="shadow-bottom"></div>
                <ul class="list-unstyled menu-categories" id="accordionExample">

                    <li class="menu">
                        <a href="#" aria-expanded="false" class="dropdown-toggle">
                            <div class="">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                    class="feather feather-home">
                                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                                    <polyline points="9 22 9 12 15 12 15 22"></polyline>
                                </svg>
                                <span>Dashboard</span>
                            </div>
                        </a>
                    </li>
                    
                    @php
                        $certificadoRoutes = request()->is('certificados*');
                        $plantillaRoutes = request()->is('certificados/plantillas*'); 
                        $smtpRoutes = request()->is('certificados/smtp*');
                    @endphp 
                    <li class="menu {{ $certificadoRoutes ? 'active' : '' }} ">
                        <a href="#certificados" data-bs-toggle="collapse" aria-expanded="{{ $certificadoRoutes ? 'true' : 'false' }}" class="dropdown-toggle">
                            <div class="">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-list"><line x1="8" y1="6" x2="21" y2="6"></line><line x1="8" y1="12" x2="21" y2="12"></line><line x1="8" y1="18" x2="21" y2="18"></line><line x1="3" y1="6" x2="3.01" y2="6"></line><line x1="3" y1="12" x2="3.01" y2="12"></line><line x1="3" y1="18" x2="3.01" y2="18"></line></svg>
                                <span>Certificados</span>
                            </div>
                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right"><polyline points="9 18 15 12 9 6"></polyline></svg>
                            </div>
                        </a>
                        <ul class="submenu list-unstyled collapse {{ $certificadoRoutes ? 'show' : '' }}" id="certificados" data-bs-parent="#certificados" style="">
                            <li class="{{ request()->is('certificados/index') ? 'active' : '' }}">
                                <a href="{{ route('certificados.index') }}"> Lista </a>
                            </li>
                            <li class="{{ request()->is('certificados/create') ? 'active' : '' }}">
                                <a href="{{ route('certificados.create') }}"> Crear </a>
                            </li>
                            <li class="{{ request()->is('certificados/subir') ? 'active' : '' }}">
                                <a href="{{ route('certificados.subir') }}">  Subir Certificados </a>
                            </li>

                            
                            <li>
                                <a href="#level-cursos" data-bs-toggle="collapse" aria-expanded="{{ request()->is('certificados/cursos*') ? 'true' : 'false' }}" class="dropdown-toggle"> Cursos <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right"><polyline points="9 18 15 12 9 6"></polyline></svg> </a>
                                <ul class="list-unstyled sub-submenu collapse {{ request()->is('certificados/cursos*') ? 'show' : '' }}" id="level-cursos" data-bs-parent="#level-cursos" style=""> 
                                    <li class="{{ request()->is('certificados/cursos') ? 'active' : '' }}">
                                        <a href="{{ route('certificados.curso.index') }}"> Lista </a>
                                    </li>
                                    <li class="{{ request()->is('certificados/cursos/create') ? 'active' : '' }}">
                                        <a href="{{ route('certificados.curso.create') }}"> Crear </a>
                                    </li>
                                </ul>
                            </li>
                            <li>
                                <a href="#level-plantillas" data-bs-toggle="collapse" aria-expanded="{{ $plantillaRoutes ? 'true' : 'false' }}" class="dropdown-toggle"> Plantillas <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right"><polyline points="9 18 15 12 9 6"></polyline></svg> </a>
                                <ul class="list-unstyled sub-submenu collapse {{ $plantillaRoutes ? 'show' : '' }}" id="level-plantillas" data-bs-parent="#certificados" style=""> 
                                    <li class="{{ request()->is('certificados/plantillas') ? 'active' : '' }}">
                                        <a href="{{ route('certificados.plantilla.index') }}"> Lista </a>
                                    </li>
                                    <li class="{{ request()->is('certificados/plantillas/create') ? 'active' : '' }}">
                                        <a href="{{ route('certificados.plantilla.create') }}"> Crear </a>
                                    </li>
                                </ul>
                            </li>
                            <li>
                                <a href="#level-email" data-bs-toggle="collapse" aria-expanded="{{ $smtpRoutes ? 'true' : 'false' }}" class="dropdown-toggle"> Email <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right"><polyline points="9 18 15 12 9 6"></polyline></svg> </a>
                                <ul class="list-unstyled sub-submenu collapse {{ $smtpRoutes ? 'show' : '' }}" id="level-email" data-bs-parent="#certificados" style=""> 
                                    <li class="{{ request()->is('certificados/smtp/email-test') ? 'active' : '' }}">
                                        <a href="{{ route('certificados.smtp.email-test') }}"> Probar Email </a>
                                    </li>
                                    <li class="{{ request()->is('certificados/smtp') ? 'active' : '' }}">
                                        <a href="{{ route('certificados.smtp.index') }}"> Configuración SMTP </a>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </li>

                    @php
                        $carnetRoutes = request()->is('carnets/*');
                    @endphp
                    <li class="menu {{ $carnetRoutes ? 'active' : '' }}">
                        <a href="#carnets" data-bs-toggle="collapse" aria-expanded="{{ $carnetRoutes ? 'true' : 'false' }}"
                            class="dropdown-toggle">
                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-credit-card">
                                    <rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect>
                                    <line x1="1" y1="10" x2="23" y2="10"></line>
                                </svg>
                                <span>Carnets</span>
                            </div>
                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                    class="feather feather-chevron-right">
                                    <polyline points="9 18 15 12 9 6"></polyline>
                                </svg>
                            </div>
                        </a>

                        <ul class="collapse submenu list-unstyled {{ $carnetRoutes ? 'show' : '' }}" id="carnets"
                            data-bs-parent="#accordionExample">
                            <li class="{{ request()->is('carnets/index') ? 'active' : '' }}">
                                <a href="{{ route('carnets.index') }}"> Lista </a>
                            </li>
                            <li class="{{ request()->is('carnets/create') ? 'active' : '' }}">
                                <a href="{{ route('carnets.create') }}"> Crear </a>
                            </li>
                            <li class="{{ request()->is('carnets/subir') ? 'active' : '' }}">
                                <a href="{{ route('carnets.subir') }}"> Subir carnets </a>
                            </li>
                        </ul>
                        
                    @php
                        $settingsRoutes = request()->is('settings*');
                    @endphp
                    <li class="menu {{ $settingsRoutes ? 'active' : '' }}">
                        <a href="{{ route('settings.index') }}" aria-expanded="{{ request()->is('settings*') ? 'true' : 'false' }}" class="dropdown-toggle">
                            <div class="">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-settings">
                                    <circle cx="12" cy="12" r="3"></circle>
                                    <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1 1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06-.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
                                </svg>
                                <span>Ajustes</span>
                            </div>
                        </a>
                    </li>
                </ul>
                
            </nav>

        </div>