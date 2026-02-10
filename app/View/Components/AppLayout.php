<?php

namespace App\View\Components;

use Illuminate\View\Component;

class AppLayout extends Component
{
    public $seo;
    
    /**
     * Create a new component instance.
     */
    public function __construct($seo = null)
    {
        $this->seo = $seo ?? [];
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render()
    {
        return view('layouts.app');
    }
}