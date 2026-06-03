<div class="sidebar-wrapper sidebar-theme">

            <nav id="sidebar">

                <div class="navbar-nav theme-brand flex-row  text-center">
                    <div class="nav-logo d-flex justify-content-center align-items-center w-100">
                        <div class="nav-item theme-logo d-flex">
                            <a href="#">
                                <img src="{{ asset('main-1/logo.png') }}" class="navbar-logo" alt="logo">
                            </a>
                        </div>
                        {{-- <div class="nav-item theme-text">
                            <a href="#" class="nav-link"> SIEM </a>
                        </div> --}}
                    </div>
                    <div class="nav-item sidebar-toggle">
                        <div class="btn-toggle sidebarCollapse">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevrons-left"><polyline points="11 17 6 12 11 7"></polyline><polyline points="18 17 13 12 18 7"></polyline></svg>
                        </div>
                    </div>
                </div>

                <ul class="list-unstyled menu-categories" id="accordionExample">

                    <li class="menu {{ Request::is('verificar-*') ? 'active' : '' }}">
                        <a href="#certificados" data-bs-toggle="collapse" aria-expanded="{{ Request::is('verificar-*') ? 'true' : 'false' }}"
                            class="dropdown-toggle">
                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-book-open">
                                    <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                                    <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                                </svg>
                                <span>Verificar</span>
                            </div>
                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                    class="feather feather-chevron-right">
                                    <polyline points="9 18 15 12 9 6"></polyline>
                                </svg>
                            </div>
                        </a>
                        <ul class="collapse submenu list-unstyled {{ Request::is('carnet','certificado') ? 'show' : '' }}" id="certificados"
                            data-bs-parent="#accordionExample">
                            <li class="{{ Request::is('certificado') ? 'active' : '' }}">
                                <a href="{{ route('verificar.certificado.index') }}"> Certificado </a>
                            </li>
                            <li class="{{ Request::is('carnet') ? 'active' : '' }}">
                                <a href="{{ route('verificar.carnet.index') }}"> Carnet Estudiante </a>
                            </li>
                        </ul>
                    </li>

                </ul>
                
            </nav>

        </div>