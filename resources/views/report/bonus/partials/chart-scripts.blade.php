@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('Chart script loaded');
    console.log('User role:', '{{ auth()->user()->role }}');
    
    @if(isset($chartData) && isset($chartData['monthly']))
        // Monthly Chart (UNTUK SEMUA ROLE)
        const monthlyCtx = document.getElementById('monthlyChart');
        if (monthlyCtx) {
            new Chart(monthlyCtx.getContext('2d'), {
                type: 'line',
                data: {
                    labels: {!! json_encode($chartData['monthly']['labels'] ?? ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des']) !!},
                    datasets: [
                        {
                            label: 'Gross Profit (Rp)',
                            data: {!! json_encode($chartData['monthly']['gp'] ?? array_fill(0,12,0)) !!},
                            borderColor: 'rgb(234, 179, 8)',
                            backgroundColor: 'rgba(234, 179, 8, 0.1)',
                            borderWidth: 2,
                            tension: 0.1,
                            yAxisID: 'y'
                        },
                        {
                            label: 'Bonus (Rp)',
                            data: {!! json_encode($chartData['monthly']['bonus'] ?? array_fill(0,12,0)) !!},
                            borderColor: 'rgb(168, 85, 247)',
                            backgroundColor: 'rgba(168, 85, 247, 0.1)',
                            borderWidth: 2,
                            tension: 0.1,
                            yAxisID: 'y'
                        },
                        {
                            label: 'Jumlah SO',
                            data: {!! json_encode($chartData['monthly']['total_so'] ?? array_fill(0,12,0)) !!},
                            borderColor: 'rgb(59, 130, 246)',
                            backgroundColor: 'rgba(59, 130, 246, 0.1)',
                            borderWidth: 2,
                            tension: 0.1,
                            yAxisID: 'y1',
                            borderDash: [5, 5]
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    aspectRatio: 2,
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    let label = context.dataset.label || '';
                                    if (context.dataset.label.includes('Rp')) {
                                        return label + ': Rp ' + context.parsed.y.toLocaleString('id-ID');
                                    }
                                    return label + ': ' + context.parsed.y;
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            ticks: {
                                callback: function(value) {
                                    return 'Rp ' + value.toLocaleString('id-ID', {
                                        notation: 'compact',
                                        compactDisplay: 'short'
                                    });
                                }
                            }
                        },
                        y1: {
                            position: 'right',
                            grid: { drawOnChartArea: false },
                            ticks: { stepSize: 1 }
                        }
                    }
                }
            });
        }

        // SECONDARY CHART (BERDASARKAN ROLE)
        @if(isset($chartData['secondary']))
            @if(auth()->user()->isAdmin())
                // Top 5 Wilayah Chart
                const wilayahCtx = document.getElementById('wilayahChart');
                if (wilayahCtx) {
                    new Chart(wilayahCtx.getContext('2d'), {
                        type: 'doughnut',
                        data: {
                            labels: {!! json_encode($chartData['secondary']['labels'] ?? []) !!},
                            datasets: [{
                                data: {!! json_encode($chartData['secondary']['total_gp'] ?? []) !!},
                                backgroundColor: [
                                    'rgba(59, 130, 246, 0.8)',
                                    'rgba(16, 185, 129, 0.8)',
                                    'rgba(245, 158, 11, 0.8)',
                                    'rgba(139, 92, 246, 0.8)',
                                    'rgba(236, 72, 153, 0.8)'
                                ]
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                tooltip: {
                                    callbacks: {
                                        label: function(context) {
                                            let label = context.label || '';
                                            let value = context.raw;
                                            let total = context.dataset.data.reduce((a, b) => a + b, 0);
                                            let percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                            return label + ': Rp ' + value.toLocaleString('id-ID') + ' (' + percentage + '%)';
                                        }
                                    }
                                }
                            }
                        }
                    });
                }
            @elseif(auth()->user()->isSbu())
                // Top 5 Partner Chart
                const partnerCtx = document.getElementById('partnerChart');
                if (partnerCtx) {
                    new Chart(partnerCtx.getContext('2d'), {
                        type: 'bar',
                        data: {
                            labels: {!! json_encode($chartData['secondary']['labels'] ?? []) !!},
                            datasets: [
                                {
                                    label: 'Gross Profit (Rp)',
                                    data: {!! json_encode($chartData['secondary']['total_gp'] ?? []) !!},
                                    backgroundColor: 'rgba(59, 130, 246, 0.8)'
                                },
                                {
                                    label: 'Bonus (Rp)',
                                    data: {!! json_encode($chartData['secondary']['total_bonus'] ?? []) !!},
                                    backgroundColor: 'rgba(168, 85, 247, 0.8)'
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            indexAxis: 'y',
                            plugins: {
                                tooltip: {
                                    callbacks: {
                                        label: function(context) {
                                            return context.dataset.label + ': Rp ' + context.raw.toLocaleString('id-ID');
                                        }
                                    }
                                }
                            }
                        }
                    });
                }
            @elseif(auth()->user()->isPartner())
                // Top 5 Produk Chart
                const productCtx = document.getElementById('productChart');
                if (productCtx) {
                    new Chart(productCtx.getContext('2d'), {
                        type: 'bar',
                        data: {
                            labels: {!! json_encode($chartData['secondary']['labels'] ?? []) !!},
                            datasets: [
                                {
                                    label: 'Quantity Terjual',
                                    data: {!! json_encode($chartData['secondary']['total_qty'] ?? []) !!},
                                    backgroundColor: 'rgba(59, 130, 246, 0.8)',
                                    yAxisID: 'y'
                                },
                                {
                                    label: 'Pendapatan (Rp)',
                                    data: {!! json_encode($chartData['secondary']['total_revenue'] ?? []) !!},
                                    backgroundColor: 'rgba(16, 185, 129, 0.8)',
                                    yAxisID: 'y1'
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                tooltip: {
                                    callbacks: {
                                        label: function(context) {
                                            if (context.dataset.label.includes('Rp')) {
                                                return context.dataset.label + ': Rp ' + context.raw.toLocaleString('id-ID');
                                            }
                                            return context.dataset.label + ': ' + context.raw;
                                        }
                                    }
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    title: { display: true, text: 'Quantity' }
                                },
                                y1: {
                                    position: 'right',
                                    beginAtZero: true,
                                    title: { display: true, text: 'Pendapatan (Rp)' },
                                    grid: { drawOnChartArea: false },
                                    ticks: {
                                        callback: function(value) {
                                            return 'Rp ' + value.toLocaleString('id-ID', {
                                                notation: 'compact'
                                            });
                                        }
                                    }
                                }
                            }
                        }
                    });
                }
            @endif
        @endif
    @endif
});
</script>
@endpush