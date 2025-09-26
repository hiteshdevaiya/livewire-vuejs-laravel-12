<?php

namespace App\Livewire\Admin\Dashboard;

use Livewire\Component;

class OrdersChart extends Component
{
    public string $chartId = 'ordersChart';
    public string $title = 'Orders Statistic';
    public array $labels = [];
    public array $data = [];
    public array $dataline = [];

    // Chart configuration
    public array $filterOptions = ['day', 'weekly', 'monthly', 'yearly'];
    public string $selectedFilter = 'day';

    protected $listeners = ["update-orders-chart" => 'updateData'];

    public function mount(array $labels, array $data, array $dataline)
    {
        $this->labels = $labels;
        $this->data = $data;
        $this->dataline = $dataline;
    }

    public function updateData($labels, $data, $dataline)
    {
        $this->labels = $labels;
        $this->data = $data;
        $this->dataline = $dataline;

        $this->dispatch("chart-updated", labels: $labels, data: $data, dataline: $dataline);
    }

    public function updateFilter($value)
    {
        $this->selectedFilter = $value;
        $this->dispatch('orders-filter', filter: $value);
    }

    public function render()
    {
        return view('livewire.admin.dashboard.orders-chart');
    }
}
