<?php

namespace App\View\Components\Games;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class CarouselGame extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(public $game)
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.games.carousel-game');
    }
}
