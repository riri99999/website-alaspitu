
const ctx = document.getElementById('salesChart');

if (ctx) {
    const labels = JSON.parse(ctx.dataset.labels);
    const values = JSON.parse(ctx.dataset.values);


    // Plugin untuk membuat blok hijau di belakang grafik
    const verticalBands = {
        id: 'verticalBands',

        beforeDatasetsDraw(chart) {
            const { ctx, chartArea, scales } = chart;

            if (!chartArea) return;

            const { top, bottom } = chartArea;
            const x = scales.x;
            const count = labels.length;

            if (count < 2) return;

            const step =
                x.getPixelForTick(1) - x.getPixelForTick(0);

            const bandWidth = step * 0.55;

            ctx.save();

            for (let i = 0; i < count; i++) {
                const center = x.getPixelForTick(i);

                ctx.fillStyle = 'rgba(220, 240, 226, 0.65)';

                ctx.fillRect(
                    center - bandWidth / 2,
                    top,
                    bandWidth,
                    bottom - top
                );
            }

            ctx.restore();
        }
    };

    new Chart(ctx, {
        type: 'line',

        data: {
            labels: labels,

            datasets: [{
                label: 'Pendapatan',
                data: values,

                borderColor: '#205f43',
                borderWidth: 4,

                tension: 0.45,
                cubicInterpolationMode: 'monotone',

                pointRadius: 0,
                pointHoverRadius: 5,

                fill: false
            }]
        },

        plugins: [verticalBands],

        options: {
            responsive: true,
            maintainAspectRatio: false,

            layout: {
                padding: {
                    top: 15,
                    right: 10,
                    bottom: 0,
                    left: 0
                }
            },

            plugins: {
                legend: {
                    display: false
                },

                tooltip: {
                    backgroundColor: '#205f43',
                    padding: 12,
                    displayColors: false,

                    callbacks: {
                        label(context) {
                            return 'Rp ' +
                                new Intl.NumberFormat('id-ID')
                                    .format(context.raw);
                        }
                    }
                }
            },

            scales: {
                x: {
                    offset: true,

                    grid: {
                        display: false
                    },

                    border: {
                        display: false
                    },

                    ticks: {
                        color: '#205f43',
                        padding: 12,

                        font: {
                            size: 14,
                            weight: '500'
                        }
                    }
                },

                y: {
                    beginAtZero: true,

                    grid: {
                        display: false
                    },

                    border: {
                        display: false
                    },

                    ticks: {
                        count: 3,
                        padding: 12,

                        color: '#205f43',

                        font: {
                            size: 13
                        },

                        callback(value) {
                            if (value >= 1000000) {
                                return (value / 1000000) + 'jt';
                            }

                            return value.toLocaleString('id-ID');
                        }
                    }
                }
            }
        }
    });
}
