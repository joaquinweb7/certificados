<?php

namespace App\Http\Controllers\Carnets;

use App\Http\Controllers\Controller;
use App\Models\Carnets\Carnet;
use Illuminate\Http\Request;

class VerificarCarnetController extends Controller
{

    public function index(Request $request)
    {
        $request->validate([
            'code' => 'nullable|string|max:100'
        ]);

        if (!($request->code == null)) {
            $carnet = Carnet::where('codigo_estudiante', $request->code)->first();
        }else{
            $carnet = null;
        }
        

        return view('main-1.verificar.carnets.verificacion.verificar', compact('carnet'));
    }

}
