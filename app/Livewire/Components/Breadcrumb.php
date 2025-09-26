<?php

namespace App\Livewire\Components;

use Livewire\Component;

class Breadcrumb extends Component
{
    public array $links;

    public function __construct(array $links = [])
    {
        $this->links = $links;
    }

    public function render()
    {
        return view('livewire.components.breadcrumb');
    }
}
