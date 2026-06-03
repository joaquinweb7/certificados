<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Carnets\CarnetController;
use App\Http\Controllers\Certificados\CsvController;
use App\Http\Controllers\Certificados\EmailController;
use App\Http\Controllers\Carnets\VerificarCarnetController;
use App\Http\Controllers\Certificados\CertificadoController;
use App\Http\Controllers\Certificados\CursoCertificadoController;
use App\Http\Controllers\Certificados\GeneradorCertificadoController;
use App\Http\Controllers\Certificados\PlantillaCertificadoController;
use App\Http\Controllers\Certificados\VerificarCertificadoController;


## LOGIN ##
Route::get('/login', [AuthController::class, 'indexLogin'])->name('login');
Route::post('/login', [AuthController::class, 'storeLogin'])->name('login');

## VERIFICACION DE CERTIFICADOS ##
Route::get('/certificado', [VerificarCertificadoController::class, 'index'])->name('verificar.certificado.index');
Route::get('/descargar-certificado/{codigo}', [VerificarCertificadoController::class, 'descargarView'])->name('verificar.certificado.descargar');
Route::post('/descargar-certificado/{codigo}', [VerificarCertificadoController::class, 'descargarCertificado']);
## VERIFICACION DE CARNETS ## 
Route::get('/carnet', [VerificarCarnetController::class, 'index'])->name('verificar.carnet.index');

Route::get('/', function(){
    return redirect()->route('verificar.certificado.index');
});




Route::middleware('auth')->group(function () {

    Route::get('logout', [AuthController::class,'logout'])->name('logout');

    // ========================================
    // AJUSTES DEL SITIO
    // ========================================
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/', [App\Http\Controllers\SettingsController::class, 'index'])->name('index');
        Route::put('/update', [App\Http\Controllers\SettingsController::class, 'update'])->name('update');
    });

    // ========================================
    // MÓDULO DE CERTIFICADOS
    // ========================================
    Route::prefix('certificados')->name('certificados.')->group(function () {

        Route::post('upload-csv', [CsvController::class, 'store'])->name('upload-csv');
        Route::post('change-image', [GeneradorCertificadoController::class, 'changeImage'])->name('change-image');
        Route::get('generate', [GeneradorCertificadoController::class, 'generate'])->name('generate');
        Route::get('download', [GeneradorCertificadoController::class, 'downloadZip'])->name('download');

        // Configuración SMTP
        Route::get('smtp', [EmailController::class, 'index'])->name('smtp.index');
        Route::get('smtp/show', [EmailController::class, 'show'])->name('smtp.show');
        Route::post('smtp/update', [EmailController::class, 'update'])->name('smtp.update');
        Route::get('smtp/email-test', [EmailController::class, 'emailTestView'])->name('smtp.email-test');
        Route::post('smtp/email-test', [EmailController::class, 'emailTest'])->name('smtp.email-test');
        Route::get('smtp/sendemails', [EmailController::class, 'sendEmails'])->name('smtp.sendEmails');
        Route::post('smtp/sendemails', [EmailController::class, 'sendEmails'])->name('smtp.sendEmails');
        Route::post('smtp/sendemail/{certificado}', [EmailController::class, 'sendEmail'])->name('smtp.sendEmail');

        // Gestión de plantillas
        Route::get('plantillas', [PlantillaCertificadoController::class, 'index'])->name('plantilla.index');
        Route::get('plantillas/create', [PlantillaCertificadoController::class, 'create'])->name('plantilla.create');
        Route::post('plantillas/store', [PlantillaCertificadoController::class, 'store'])->name('plantilla.store');
        Route::get('plantillas/{plantilla}', [PlantillaCertificadoController::class, 'show'])->name('plantilla.show');
        Route::get('plantillas/{plantilla}/edit', [PlantillaCertificadoController::class, 'edit'])->name('plantilla.edit');
        Route::get('plantillas/{plantilla}/designer', [PlantillaCertificadoController::class, 'designer'])->name('plantilla.designer');
        Route::put('plantillas/{plantilla}', [PlantillaCertificadoController::class, 'update'])->name('plantilla.update');
        Route::delete('plantillas/{plantilla}', [PlantillaCertificadoController::class, 'destroy'])->name('plantilla.destroy');

        // Gestión de Cursos
        Route::get('cursos', [CursoCertificadoController::class, 'index'])->name('curso.index');
        Route::get('cursos/data', [CursoCertificadoController::class, 'data'])->name('curso.data');
        Route::get('cursos/create', [CursoCertificadoController::class, 'create'])->name('curso.create');
        Route::post('cursos/store', [CursoCertificadoController::class, 'store'])->name('curso.store');
        Route::get('cursos/{curso}', [CursoCertificadoController::class, 'show'])->name('curso.show');
        Route::get('cursos/{curso}/edit', [CursoCertificadoController::class, 'edit'])->name('curso.edit');
        Route::put('cursos/{curso}', [CursoCertificadoController::class, 'update'])->name('curso.update');
        Route::delete('cursos/{curso}', [CursoCertificadoController::class, 'destroy'])->name('curso.destroy');

        // Generación masiva de certificados
        Route::get('/test/{plantilla}', [GeneradorCertificadoController::class, 'test'])->name('test');
        Route::get('subir', [GeneradorCertificadoController::class, 'cargar'])->name('subir');

        // CRUD de certificados
        Route::get('index', [CertificadoController::class, 'index'])->name('index');
        Route::get('create', [CertificadoController::class, 'create'])->name('create');
        Route::post('store', [CertificadoController::class, 'store'])->name('store');
        Route::get('data', [CertificadoController::class, 'data'])->name('data');
        Route::get('descargarPlantilla', [CertificadoController::class,'descargarPlantilla'])->name('descargar.plantilla');
        Route::get('{certificado}', [CertificadoController::class, 'show'])->name('show');
        Route::get('{certificado}/edit', [CertificadoController::class, 'edit'])->name('edit');
        Route::put('{certificado}', [CertificadoController::class, 'update'])->name('update');
        Route::delete('{certificado}', [CertificadoController::class, 'destroy'])->name('destroy');


    });
    // ========================================
    // MÓDULO DE CARNETS (FUTURO)
    // ========================================
    Route::prefix('carnets')->name('carnets.')->group(function () {

        // Aquí irán las rutas del módulo de carnets
        Route::get('index', [CarnetController::class, 'index'])->name('index');
        Route::get('create', [CarnetController::class, 'create'])->name('create');
        Route::post('store', [CarnetController::class, 'store'])->name('store');

        Route::get('data', [CarnetController::class, 'data'])->name('data');
        // Route::get('{carnet}', [CarnetController::class, 'show'])->name('show');
        Route::get('{carnet}/edit', [CarnetController::class, 'edit'])->name('edit');
        Route::put('{carnet}', [CarnetController::class, 'update'])->name('update');
        Route::delete('{carnet}', [CarnetController::class, 'destroy'])->name('destroy');

        Route::get('subir', [CarnetController::class, 'cargar'])->name('subir');
        Route::post('subir', action: [CarnetController::class, 'subir'])->name('subir');
        Route::get('descargarPlantilla', [CarnetController::class,'descargarPlantilla'])->name('descargar.plantilla');
    });
});

