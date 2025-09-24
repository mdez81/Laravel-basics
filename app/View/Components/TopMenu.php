<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class TopMenu extends Component
{
    public $leftItems;
    public $rightItems;
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        $this->leftItems = [
           ['name' => 'Nyitólap', 'url' => route('home')],
            ['name' => 'Blog', 'url' => route('posts.index')],
        ];

        $this->rightItems = [
            ['name' => 'Belépés', 'url' => route('login')],
            ['name' => 'Regisztáció', 'url' => route('register')],
        ];
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.top-menu');
    }
}
