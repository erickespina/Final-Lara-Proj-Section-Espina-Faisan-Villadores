

import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';

window.Alpine = Alpine;

Alpine.start();

const renderEventAttendanceChart = () => {
    const canvas = document.getElementById('event-attendance-chart');

    if (!(canvas instanceof HTMLCanvasElement)) {
        return;
    }

    const labels = JSON.parse(canvas.dataset.labels ?? '[]');
    const values = JSON.parse(canvas.dataset.values ?? '[]');

    new Chart(canvas, {
        type: 'bar',
        data: {
            labels,
            datasets: [{
                label: 'Attendance',
                data: values,
                backgroundColor: '#eab308',
                borderRadius: 8,
                maxBarThickness: 42,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
            },
            scales: {
                x: {
                    grid: { display: false },
                    border: { display: false },
                },
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 },
                    border: { display: false },
                    grid: { color: '#e2e8f0' },
                },
            },
        },
    });
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', renderEventAttendanceChart, { once: true });
} else {
    renderEventAttendanceChart();
}

import './events.js';
