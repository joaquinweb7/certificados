<?php

namespace App\View\Components\certificado;

use Closure;
use Illuminate\View\Component;
use Illuminate\Contracts\View\View;

class TagifyCertificado extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        //
    }
    
    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('main-1.components.tagify');
    }
}
