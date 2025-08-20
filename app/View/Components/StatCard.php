<?php

namespace App\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class StatCard extends Component
{
    /**
     * The card's title.
     */
    public string $title;

    /**
     * The main value to display.
     */
    public string $value;

    /**
     * The Font Awesome icon class (e.g., 'fa-calendar').
     */
    public string $icon;

    /**
     * The Bootstrap border color class (e.g., 'primary', 'success').
     */
    public string $color;

    /**
     * Create a new component instance.
     */
    public function __construct(string $title, string $value, string $icon, string $color = 'primary')
    {
        $this->title = $title;
        $this->value = $value;
        $this->icon = $icon;
        $this->color = $color;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View
    {
        return view('components.stat-card');
    }
}
