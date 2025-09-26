<?php

namespace App\Livewire\Admin\Dashboard;

use Livewire\Component;

class UsersChart extends Component
{
    public string $chartId = 'usersChart';
    public string $title = 'Users';
    public array $labels = [];
    public array $data = [];

    // Chart configuration
    public array $filterOptions = ['day', 'weekly', 'monthly', 'yearly'];
    public string $selectedFilter = 'day';

    protected $listeners = ["update-users-chart" => 'updateData'];

    public function mount(array $labels, array $data)
    {
        $this->labels = $labels;
        $this->data = $data;
    }

    public function updateData($labels, $data)
    {
        $this->labels = $labels;
        $this->data = $data;

        $this->dispatch("chart-updated", labels: $labels, data: $data);
    }

    public function updateFilter($value)
    {
        $this->selectedFilter = $value;
        $this->dispatch('users-filter', filter: $value);
    }

    public function render()
    {
        return view('livewire.admin.dashboard.users-chart');
    }
}
