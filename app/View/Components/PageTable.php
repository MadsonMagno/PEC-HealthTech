<?php

namespace App\View\Components;

use Illuminate\View\Component;

class PageTable extends Component
{

    public $registros;
    public $search;
    public $select;
    public $buttons;
    public $actions;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($registros, $search=false, $select=false, $buttons=false, $actions = true)
    {
        $this->registros = $registros;
        $this->search = $search;
        $this->select = $select;
        $this->buttons = $buttons;
        $this->actions = $actions;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.page-table');
    }
}
