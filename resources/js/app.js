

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
                backgroundColor: '#22d3ee',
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

const searchInput = document.querySelector('[data-live-search]');
if (searchInput instanceof HTMLInputElement) {
    const rows = [...document.querySelectorAll('[data-event-row]')];
    const emptyState = document.querySelector('[data-no-live-results]');
    searchInput.addEventListener('input', () => {
        const query = searchInput.value.trim().toLocaleLowerCase();
        let visibleRows = 0;
        rows.forEach((row) => {
            const matches = row.dataset.search?.includes(query) ?? false;
            row.classList.toggle('hidden', !matches);
            visibleRows += Number(matches);
        });
        emptyState?.classList.toggle('hidden', visibleRows > 0 || rows.length === 0);
    });
}

document.querySelectorAll('[data-confirm-delete]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!window.confirm('Delete this event? This cannot be undone.')) {
            event.preventDefault();
        }
    });
});

const startTime = document.querySelector('#start_time');
const endTime = document.querySelector('#end_time');
const durationPreview = document.querySelector('[data-duration-preview]');
if (startTime instanceof HTMLInputElement && endTime instanceof HTMLInputElement && durationPreview) {
    const updateDuration = () => {
        if (!startTime.value || !endTime.value) {
            durationPreview.textContent = 'Choose a start and end time to see the event duration.';
            return;
        }
        const [startHour, startMinute] = startTime.value.split(':').map(Number);
        const [endHour, endMinute] = endTime.value.split(':').map(Number);
        const minutes = endHour * 60 + endMinute - (startHour * 60 + startMinute);
        durationPreview.textContent = minutes > 0
            ? `Event duration: ${Math.floor(minutes / 60)} hr ${minutes % 60} min`
            : 'End time must be later than start time.';
    };
    startTime.addEventListener('input', updateDuration);
    endTime.addEventListener('input', updateDuration);
    updateDuration();
}
