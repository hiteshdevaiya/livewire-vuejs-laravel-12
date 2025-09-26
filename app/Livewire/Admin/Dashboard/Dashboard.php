<?php

namespace App\Livewire\Admin\Dashboard;

use App\Livewire\Admin\Layout\BaseComponent;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;

#[Title('Dashboard')]
class Dashboard extends BaseComponent
{
    public string $activeTab = 'weekly';
    public $custom_range;

    public string $userCount = '0';
    public string $productCount = '0';
    public string $earningCount = '0';

    public array $usersChartData = [];
    public array $usersChartLabels = [];
    public array $ordersChartData = [];
    public array $ordersChartLineData = [];
    public array $ordersChartLabels = [];

    protected $listeners = ['users-filter' => 'handleUsersFilter', 'orders-filter' => 'handleOrdersFilter'];

    public function mount()
    {
        // if (empty($this->custom_range)) {
        //     $today = now()->format('d/m/Y');
        //     $this->custom_range = "{$today} to {$today}";
        // }

        $this->updateTab($this->activeTab);
        $this->updateUsersChart('day');
        $this->updateOrdersChart('day');
    }

    public function updateTab(string $tab): void
    {
        $this->activeTab = $tab;

        match ($tab) {
            'weekly' => $this->loadWeeklyStats(),
            'monthly' => $this->loadMonthlyStats(),
            'yearly' => $this->loadYearlyStats(),
            'custom' => $this->loadCustomStats(),
            default => null,
        };
    }

    protected function generateChartLabels(string $filter): array
    {
        return match ($filter) {
            'day' => $this->getDayLabels(),
            'weekly' => $this->getWeeklyLabels(),
            'monthly' => $this->getMonthlyLabels(),
            'yearly' => $this->getYearlyLabels(),
            default => [],
        };
    }

    protected function getDayLabels(): array
    {
        $labels = [];
        $daysInMonth = now()->daysInMonth;

        for ($day = 1; $day <= $daysInMonth; $day++) {
            $labels[] = now()->setDay($day)->format('j M');
        }

        return $labels;
    }

    protected function getWeeklyLabels(): array
    {
        $labels = [];
        $startDate = now()->startOfMonth()->startOfWeek();
        $endDate = now()->endOfMonth()->endOfWeek();

        $currentWeek = $startDate->copy();
        $weekCount = 1;

        while ($currentWeek->lte($endDate)) {
            if ($currentWeek->copy()->endOfWeek()->gte(now()->startOfMonth())) {
                $labels[] = 'Week ' . $weekCount;
                $weekCount++;
            }
            $currentWeek->addWeek();
        }

        return $labels;
    }

    protected function getMonthlyLabels(): array
    {
        $labels = [];
        $start = now()->startOfYear();
        $end = now()->endOfYear();

        $current = $start->copy();

        while ($current->lte($end)) {
            $labels[] = $current->format('M');
            $current->addMonth();
        }

        return $labels;
    }

    protected function getYearlyLabels(): array
    {
        $labels = [];
        $currentYear = now()->year;

        for ($year = $currentYear; $year >= $currentYear - 10; $year--) {
            $labels[] = $year;
        }

        return array_reverse($labels);
    }

    public function handleUsersFilter($filter)
    {
        $this->updateUsersChart($filter);

        $this->dispatch("update-users-chart", labels: $this->usersChartLabels, data: $this->usersChartData);
    }

    public function updateUsersChart($filter)
    {
        $this->usersChartLabels = $this->generateChartLabels($filter);
        $this->usersChartData = [];

        switch ($filter) {
            case 'day':
                $daysInMonth = now()->daysInMonth;
                for ($day = 1; $day <= $daysInMonth; $day++) {
                    $date = now()->copy()->startOfMonth()->setDay($day);

                    $this->usersChartData[] = User::whereDate('created_at', $date)->count();
                }
            break;

            case 'weekly':
                $startDate = now()->startOfMonth()->startOfWeek();
                $endDate = now()->endOfMonth()->endOfWeek();
                $currentWeek = $startDate->copy();

                while ($currentWeek->lte($endDate)) {
                    if ($currentWeek->copy()->endOfWeek()->gte(now()->startOfMonth())) {
                        $weekStart = $currentWeek->copy();
                        $weekEnd = $currentWeek->copy()->endOfWeek();

                        $weekStart = max($weekStart, now()->startOfMonth());
                        $weekEnd = min($weekEnd, now()->endOfMonth());

                        $this->usersChartData[] = User::whereBetween('created_at', [$weekStart, $weekEnd])->count();
                    }
                    $currentWeek->addWeek();
                }
                break;

            case 'monthly':
                $startDate = now()->startOfYear();
                $endDate = now()->endOfYear();
                $currentMonth = $startDate->copy();

                while ($currentMonth->lte($endDate)) {
                    $monthStart = $currentMonth->copy()->startOfMonth();
                    $monthEnd = $currentMonth->copy()->endOfMonth();

                    $this->usersChartData[] = User::whereBetween('created_at', [$monthStart, $monthEnd])->count();
                    $currentMonth->addMonth();
                }
                break;

            case 'yearly':

                $currentYear = now()->year;

                for ($year = $currentYear; $year >= $currentYear - 10; $year--) {
                    $this->usersChartData[] = User::whereYear('created_at', $year)->count();
                }
                $this->usersChartData = array_reverse($this->usersChartData);
                break;
            }
    }

    public function handleOrdersFilter($filter)
    {
        $this->updateOrdersChart($filter);

        $this->dispatch("update-orders-chart", labels: $this->ordersChartLabels, data: $this->ordersChartData, dataline: $this->ordersChartLineData);
    }

    public function updateOrdersChart($filter)
    {
        $this->ordersChartLabels = $this->generateChartLabels($filter);
        $this->ordersChartData = [];
        $this->ordersChartLineData = [];

        switch ($filter) {
            case 'day':
                $daysInMonth = now()->daysInMonth;
                for ($day = 1; $day <= $daysInMonth; $day++) {
                    $date = now()->copy()->startOfMonth()->setDay($day);

                    $this->ordersChartData[] = 0;
                    $this->ordersChartLineData[] = 0;
                }
                break;

            case 'weekly':
                $startDate = now()->startOfMonth()->startOfWeek();
                $endDate = now()->endOfMonth()->endOfWeek();
                $currentWeek = $startDate->copy();

                while ($currentWeek->lte($endDate)) {
                    if ($currentWeek->copy()->endOfWeek()->gte(now()->startOfMonth())) {
                        $weekStart = $currentWeek->copy();
                        $weekEnd = $currentWeek->copy()->endOfWeek();

                        $weekStart = max($weekStart, now()->startOfMonth());
                        $weekEnd = min($weekEnd, now()->endOfMonth());

                        $this->ordersChartData[] = 0;
                        $this->ordersChartLineData[] = 0;
                    }
                    $currentWeek->addWeek();
                }
                break;

            case 'monthly':
                $startDate = now()->startOfYear();
                $endDate = now()->endOfYear();
                $currentMonth = $startDate->copy();

                while ($currentMonth->lte($endDate)) {
                    $monthStart = $currentMonth->copy()->startOfMonth();
                    $monthEnd = $currentMonth->copy()->endOfMonth();

                    $this->ordersChartData[] = 0;
                    $this->ordersChartLineData[] = 0;

                    $currentMonth->addMonth();
                }
                break;

            case 'yearly':
                $currentYear = now()->year;

                for ($year = $currentYear; $year >= $currentYear - 10; $year--) {

                    $this->ordersChartData[] = 0;
                    $this->ordersChartLineData[] = 0;
                }
                $this->ordersChartData = array_reverse($this->ordersChartData);
                $this->ordersChartLineData = array_reverse($this->ordersChartLineData);
                break;
        }
    }

    protected function getDateRange($start, $end)
    {
        $this->userCount = User::whereBetween('created_at', [$start, $end])->count();
        $this->productCount = 0;
        $this->earningCount = 0;
    }

    protected function loadWeeklyStats()
    {
        $start = now()->startOfWeek();
        $end = now()->endOfWeek();
        $this->getDateRange($start, $end);
    }

    protected function loadMonthlyStats()
    {
        $start = now()->startOfMonth();
        $end = now()->endOfMonth();
        $this->getDateRange($start, $end);
    }

    protected function loadYearlyStats()
    {
        $start = now()->startOfYear();
        $end = now()->endOfYear();
        $this->getDateRange($start, $end);
    }

    protected function loadCustomStats()
    {
        [$start, $end] = explode(' to ', $this->custom_range . ' to ');

        if (empty(trim($start))) {
            return;
        }

        try {
            $startDate = Carbon::createFromFormat('d/m/Y', trim($start))->startOfDay();

            $endDate = $end
                ? Carbon::createFromFormat('d/m/Y', trim($end))->endOfDay()
                : Carbon::createFromFormat('d/m/Y', trim($start))->endOfDay();
        } catch (\Exception $e) {
            $startDate = $endDate = now();
        }

        $this->getDateRange($startDate, $endDate);
    }

    public function render()
    {
        $admin = Auth::guard('admin')->user();

        return view('livewire.admin.dashboard.dashboard', [
            'admin' => $admin,
            'users' => $this->userCount,
            'products' => $this->productCount,
            'earnings' => $this->earningCount
        ]);
    }
}
