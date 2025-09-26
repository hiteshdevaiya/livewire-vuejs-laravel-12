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
            initOrdersChart();
        });

        document.addEventListener('livewire:navigated', () => {
            initOrdersChart();
        });

        // Initialize chart variable outside functions
        let ordersChart = null;

        function initOrdersChart() {
            const canvas = document.getElementById('{{ $chartId }}');
            if (!canvas) return;

            // Check if chart exists and is a Chart instance before destroying
            if (ordersChart && typeof ordersChart.destroy === 'function') {
                ordersChart.destroy();
            }

            const ctx = canvas.getContext('2d');

            ordersChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: @json($labels),
                    datasets: [{
                            type: "bar",
                            label: "Background",
                            data: @json($data),
                            backgroundColor: "#E7E7E7",
                            hoverBackgroundColor: "#FFCD05",
                            borderRadius: 20,
                            maxBarThickness: 32,
                            order: 2,
                        },
                        {
                            type: "line",
                            label: "Deals",
                            data: @json($dataline),
                            backgroundColor: "#FFCD05",
                            borderColor: "#FFCD05",
                            pointBackgroundColor: "#FFFFFF",
                            pointBorderColor: "#FFCD05",
                            pointHoverRadius: 5,
                            pointHoverBorderWidth: 4,
                            pointHoverBackgroundColor: "#FFCD05",
                            pointHoverBorderColor: "#FFFFFF",
                            pointRadius: 5,
                            borderWidth: 4,
                            tension: 0,
                            order: 1,
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                title: (tooltipItems) => {
                                    return tooltipItems[0].label;
                                },
                                label: (tooltipItem) =>
                                    `🟡 Deals : ${tooltipItem.formattedValue}`,
                            },
                            backgroundColor: "#fff",
                            borderColor: "#eee",
                            borderWidth: 1,
                            titleColor: "#111827",
                            bodyColor: "#111827",
                            titleFont: {
                                size: 14,
                                weight: "500",
                                family: "Outfit, sans-serif",
                            },
                            bodyFont: {
                                size: 14,
                                weight: "500",
                                family: "Outfit, sans-serif",
                            },
                            padding: 10,
                            displayColors: false,
                        },
                    },
                    scales: {
                        x: {
                            stacked: false,
                            grid: {
                                display: false
                            },
                            border: {
                                display: false
                            },
                            ticks: {
                                color: "#282828",
                                font: {
                                    size: 14,
                                    weight: "500",
                                    family: "Outfit, sans-serif",
                                },
                            },
                        },
                        y: {
                            stacked: false,
                            beginAtZero: true,
                            border: {
                                display: false
                            },
                            ticks: {
                                stepSize: 20,
                                color: "#282828",
                                font: {
                                    size: 14,
                                    weight: "500",
                                    family: "Outfit, sans-serif",
                                },
                            },
                            grid: {
                                color: "#f1f1f1",
                                drawTicks: false,
                            },
                        },
                    },
                },
            });
        }

        function updateOrdersChart(labels, barData, lineData) {
            if (ordersChart && typeof ordersChart.update === 'function') {
                ordersChart.data.labels = labels;
                ordersChart.data.datasets[0].data = barData;
                ordersChart.data.datasets[1].data = lineData;
                ordersChart.update();
            } else {
                initOrdersChart();
            }
        }

        Livewire.on('update-orders-chart', (params) => {
            updateOrdersChart(params.labels, params.data, params.dataline);
        });
    </script>
@endpush
