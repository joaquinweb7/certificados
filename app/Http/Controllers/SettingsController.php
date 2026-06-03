<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class SettingsController extends Controller
{
    public function index()
    {
        // Get current site settings from config or database
        $siteName = config('app.name', 'VERIFICADOR SIEM');
        $currentLogo = asset('main-1/logo.png');
        
        return view('main-1.settings.index', compact('siteName', 'currentLogo'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'site_name' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        // Update site name (you might want to store this in database or config)
        // For now, we'll just update the session
        session(['site_name' => $request->site_name]);

        // Handle logo upload
        if ($request->hasFile('logo')) {
            $logo = $request->file('logo');
            $logoName = 'logo.' . $logo->getClientOriginalExtension();
            
            // Store in public/main-1 directory
            $logo->move(public_path('main-1'), $logoName);
            
            session(['logo_updated' => true]);
        }

        return redirect()->route('settings.index')
            ->with('success', 'Configuración del sitio actualizada correctamente.');
    }
}
