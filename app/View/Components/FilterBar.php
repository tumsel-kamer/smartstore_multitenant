<?php

namespace App\View\Components;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\View\Component;

class FilterBar extends Component
{
    public string $action;
    public Collection $categories;
    public ?string $search;
    public ?string $categoryId;
    public ?string $stockStatus;
    public ?string $dateFrom;
    public ?string $dateTo;
    public bool $isFiltered;

    /**
     * Create a new component instance.
     *
     * @param string $action The form action URL.
     * @param \Illuminate\Database\Eloquent\Collection $categories The list of categories for the dropdown.
     */
    public function __construct(string $action, Collection $categories)
    {
        $this->action = $action;
        $this->categories = $categories;
        $this->search = request('search');
        $this->categoryId = request('category_id');
        $this->stockStatus = request('stock_status');
        $this->dateFrom = request('date_from');
        $this->dateTo = request('date_to');
        $this->isFiltered = $this->search || $this->categoryId || $this->stockStatus || $this->dateFrom || $this->dateTo;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.filter-bar');
    }
}
