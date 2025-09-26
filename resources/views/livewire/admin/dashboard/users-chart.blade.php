<div class="border border-[#E7E7E7] rounded-xl bg-white mb-6 pb-3">
    <div class="flex items-center justify-between mb-5 py-5 px-6 border-b border-[#E7E7E7]">
        <div class="text-lg font-bold">{{ $title }}</div>
        <select wire:model="selectedFilter" wire:change="updateFilter($event.target.value)"
            class="text-sm font-medium block bg-white border border-[#E7E7E7] rounded-sm py-[7px] px-3.5 min-w-[86px] appearance-none focus:outline-0 pr-6">
            @foreach ($filterOptions as $option)
                <option value="{{ $option }}">{{ ucfirst($option) }}</option>
            @endforeach
        </select>
    </div>
    <div class="!h-[287px]">
        <canvas class="px-6 !w-full" id="{{ $chartId }}" wire:ignore></canvas>
    </div>
</div>

@push('scripts')
    <script>
        document.addEventListener('livewire:init', () => {
            initUsersChart();
        });

        document.addEventListener('livewire:navigated', () => {
            initUsersChart();
        });

        // Initialize chart variable outside functions
        let usersChart = null;

        function initUsersChart() {
            const canvas = document.getElementById('{{ $chartId }}');
            if (!canvas) return;

            // Check if chart exists and is a Chart instance before destroying
            if (usersChart && typeof usersChart.destroy === 'function') {
                usersChart.destroy();
            }

            const ctx = canvas.getContext('2d');

            usersChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: @json($labels),
                    datasets: [{
                        label: "Earnings",
                        data: @json($data),
                        backgroundColor: "#FF8228",
                        borderRadius: 3,
                        maxBarThickness: 32,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                color: "#282828",
                                font: {
                                    size: 14,
                                    weight: "500",
                                    family: "Outfit, sans-serif"
                                }
                            }
                        },
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: (value) =>
                                    value >= 1000 ? `${value / 1000}k` : value,
                                stepSize: 2000,
                                color: "#282828",
                                font: {
                                    size: 14,
                                    weight: "500",
                                    family: "Outfit, sans-serif",
                                },
                            },
                            border: {
                                display: false
                            },
                            grid: {
                                color: "#EEEEEE",
                                drawTicks: false
                            }
                        }
                    }
                }
            });
        }

        function updateUsersChart(labels, data) {
            if (usersChart && typeof usersChart.update === 'function') {
                usersChart.data.labels = labels;
                usersChart.data.datasets[0].data = data;
                usersChart.update();
            } else {
                initUsersChart();
            }
        }

        // Handle chart updates from Livewire
        Livewire.on('update-users-chart', (params) => {
            updateUsersChart(params.labels, params.data);
        });
    </script>
@endpush
