<?php

namespace App\View\Components;

use Illuminate\Support\Facades\Route;
use Illuminate\View\Component;

class SortableLink extends Component
{
    public string $href;
    public string $iconClass = '';

    /**
     * Create a new component instance.
     *
     * @param  string  $column The database column to sort by.
     * @param  string  $title The display text for the link.
     */
    public function __construct(public string $column, public string $title)
    {
        $sortBy = request('sort_by');
        $sortDirection = request('sort_direction', 'asc');

        $newSortDirection = ($sortBy === $this->column && $sortDirection === 'asc') ? 'desc' : 'asc';

        $this->href = route(Route::currentRouteName(), array_merge(
            request()->query(),
            ['sort_by' => $this->column, 'sort_direction' => $newSortDirection]
        ));

        if ($sortBy === $this->column) {
            $this->iconClass = $sortDirection === 'asc' ? 'fa-sort-up' : 'fa-sort-down';
        }
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.sortable-link');
    }
}
