<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class DashboardLayout extends Component
{
    public $header;
    public $title;

    /**
     * Create a new component instance.
     */
    public function __construct($header = null, $title = null)
    {
        $this->header = $header ?? 'Dashboard';
        $this->title = $title ?? 'Dashboard';
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('layouts.dashboard');
    }
}
