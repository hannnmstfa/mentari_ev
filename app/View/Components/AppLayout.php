<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class AppLayout extends Component
{
    /**
     * Get the view / contents that represents the component.
     */
    public function render(): View
    {
        $responTime = round((microtime(true) - LARAVEL_START) * 1000 , 2);
        return view('layouts.app', compact('responTime'));
        
    }
}