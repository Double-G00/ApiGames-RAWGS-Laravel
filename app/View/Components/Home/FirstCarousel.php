<?php

namespace App\View\Components\home;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class FirstCarousel extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(public $games)
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.home.first-carousel');
    }
}
