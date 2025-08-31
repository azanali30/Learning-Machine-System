import './bootstrap';
import Chart from 'chart.js/auto';
import { CandlestickController, CandlestickElement } from 'chartjs-chart-financial';
Chart.register(CandlestickController, CandlestickElement);

document.addEventListener('DOMContentLoaded', () => {
    const canvas = document.getElementById('attendanceChart');
    if (!canvas) return;

    const ctx = canvas.getContext('2d');
    let chartInstance = null;

    const createGradient = () => {
        const gradient = ctx.createLinearGradient(0, 0, 0, canvas.height);
        gradient.addColorStop(0, 'rgba(79, 70, 229, 0.25)'); // indigo-600 @ 25%
        gradient.addColorStop(1, 'rgba(79, 70, 229, 0.02)');
        return gradient;
    };

    const renderChart = (labels, data, candles) => {
        const gradient = createGradient();
        if (chartInstance) chartInstance.destroy();
        chartInstance = new Chart(ctx, {
            type: 'line',
            data: {
                labels,
                datasets: [{
                    label: 'Attendance %',
                    data,
                    borderColor: '#4f46e5', // indigo-600
                    backgroundColor: gradient,
                    fill: true,
                    tension: 0.35,
                    borderWidth: 2,
                    pointRadius: 0,
                    pointHoverRadius: 3,
                }, {
                    type: 'candlestick',
                    label: 'Daily Range',
                    data: candles,
                    yAxisID: 'y',
                    color: {
                        up: '#16a34a',
                        down: '#dc2626',
                        unchanged: '#64748b'
                    },
                    borderColor: '#94a3b8',
                    barThickness: 6,
                    hidden: false,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        callbacks: {
                            label: (ctx) => ` ${ctx.parsed.y}%`
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { color: '#64748b', maxTicksLimit: 8 },
                    },
                    y: {
                        border: { display: false },
                        grid: { color: 'rgba(148, 163, 184, 0.2)', drawTicks: false },
                        ticks: { color: '#64748b', callback: (v) => `${v}%` },
                        suggestedMin: 0,
                        suggestedMax: 100,
                    }
                },
                interaction: { intersect: false, mode: 'nearest' },
            }
        });
    };

    const fetchAndRender = async (range = 7) => {
        const res = await fetch(`/dashboard/attendance-trends?range=${range}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin'
        });
        const json = await res.json();
        renderChart(json.labels, json.data, json.candles);
    };

    // Range buttons
    document.querySelectorAll('.range-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const r = parseInt(btn.dataset.range, 10);
            fetchAndRender(r);
        });
    });

    fetchAndRender(7);
});

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();
