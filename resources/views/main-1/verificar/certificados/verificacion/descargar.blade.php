@extends('main-1.verificar.layouts.app')
@section('content')
    <div class="col-12 d-flex justify-content-center align-items-center">
        <div class="col-12 col-sm-12 col-md-10 col-lg-10">
            @if (session('success'))
            <div class="alert alert-arrow-right alert-icon-right alert-light-success alert-dismissible fade show mb-4"
                role="alert">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="feather feather-alert-circle">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12" y2="16"></line>
                </svg>
                <strong>{{ session('success') }}</strong>
            </div>
            @elseif(session('error'))
            <div class="alert alert-arrow-right alert-icon-right alert-light-danger alert-dismissible fade show mb-4"
                role="alert">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="feather feather-alert-circle">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12" y2="16"></line>
                </svg>
                <strong>{{ session('error') }}</strong>
            </div>
            @endif
            <div class="statbox widget box box-shadow">
                <div class="widget-header">
                    <div class="row">
                        <div class="col-xl-12 col-md-12 col-sm-12 col-12 text-center">
                            <h4>Inserta tu CARNET para descargar tu certificado</h4>
                        </div>
                    </div>
                </div>
                <div class="widget-content widget-content-area">
                    <div class="row">
                        <div class="col-md-6 mx-auto">
                            <center>
                                <form method="post">
                                    @csrf
                                    <div class="input-group mb-3">
                                        <span class="input-group-text" id="basic-addon1">Introduce tu carnet</span>
                                        <input type="text" class="form-control" placeholder="carnet" name="carnet"
                                            aria-label="carnet" aria-describedby="basic-addon1">
                                    </div>
                                    <button class="btn btn-success mb-4 me-4" type="submit">Descargar</button>
                                </form>
                            </center>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
