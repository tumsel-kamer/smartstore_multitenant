<?php

namespace App\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Component;

class NavDropdown extends Component
{
    public string $title;
    public string $icon;
    public array $routes;
    public bool $active = false;

    /**
     * Create a new component instance.
     *
     * @param string $title The display title for the dropdown.
     * @param string $icon The Font Awesome icon class (e.g., 'fa-shopping-cart').
     * @param array $routes An array of route names to check for active state.
     */
    public function __construct(string $title, string $icon, array $routes = [])
    {
        $this->title = $title;
        $this->icon = $icon;
        $this->routes = $routes;
        $this->active = $this->determineActiveState();
    }

    private function determineActiveState(): bool
    {
        foreach ($this->routes as $route) {
            if (Route::is($route)) {
                return true;
            }
        }
        return false;
    }

    public function render(): View
    {
        return view('components.nav-dropdown');
    }
}
