<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Logo extends Component
{
    /**
     * Create a new component instance.
     */
    public $logo;
    public $logo_dark;
    public function __construct($logo = null, $logo_dark = null)
    {
        $this->logo = $logo;
        $this->logo_dark = $logo_dark;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('admin.components.logo');
    }
}
