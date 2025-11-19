<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Breadcrumb extends Component
{
    public array $itens;
    public array $routes;

    public function __construct(array $itens, array $routes)
    {
        $this->itens = $itens;
        $this->routes = $routes;
    }

    public function render()
    {
        return view('components.breadcrumb');
    }
}
