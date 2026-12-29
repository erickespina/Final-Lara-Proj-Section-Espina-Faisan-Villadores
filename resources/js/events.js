const filters = document.querySelector('[data-event-filters]');
const results = document.querySelector('[data-event-results]');
const status = document.querySelector('[data-event-status]');
const errorNotice = document.querySelector('[data-event-error]');

if (filters instanceof HTMLFormElement && results) {
    let pending;
    let debounce;
    let failed = false;

    const validateDates = () => {
        const from = filters.elements.namedItem('from');
        const to = filters.elements.namedItem('to');
        if (!(from instanceof HTMLInputElement) || !(to instanceof HTMLInputElement)) return true;
        to.setCustomValidity(from.value && to.value && to.value < from.value
            ? 'The end date must be on or after the start date.'
            : '');
        return filters.reportValidity();
    };

    const filterUrl = () => {
        const url = new URL(filters.action);
        for (const [key, value] of new FormData(filters)) {
            if (typeof value === 'string' && value.trim()) url.searchParams.set(key, value.trim());
        }
        return url;
    };

    const loadResults = async (url, historyMode = 'push') => {
        pending?.abort();
        const controller = new AbortController();
        pending = controller;
        results.setAttribute('aria-busy', 'true');
        if (status) status.textContent = 'Updating events.';

        try {
            const response = await fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                signal: controller.signal,
            });
            if (!response.ok || response.redirected) throw new Error('Unable to update results');
            const html = await response.text();
            if (controller.signal.aborted) return;
            failed = false;
            errorNotice?.classList.add('hidden');
            results.innerHTML = html;
            if (historyMode === 'replace') window.history.replaceState({}, '', url);
            if (historyMode === 'push') window.history.pushState({}, '', url);
            if (status) status.textContent = 'Event results updated.';
        } catch (error) {
            if (error.name !== 'AbortError') {
                failed = true;
                errorNotice?.classList.remove('hidden');
                if (status) status.textContent = 'Live updates are unavailable.';
            }
        } finally {
            if (pending === controller) results.setAttribute('aria-busy', 'false');
        }
    };

    filters.addEventListener('submit', (event) => {
        clearTimeout(debounce);
        if (failed) return;
        if (!validateDates()) {
            event.preventDefault();
            return;
        }
        event.preventDefault();
        loadResults(filterUrl());
    });

    filters.addEventListener('input', (event) => {
        clearTimeout(debounce);
        pending?.abort();
        if (event.target?.name !== 'search') return;
        debounce = setTimeout(() => {
            if (validateDates()) loadResults(filterUrl(), 'replace');
        }, 350);
    });

    filters.addEventListener('change', (event) => {
        if (event.target?.name === 'search') return;
        clearTimeout(debounce);
        if (validateDates()) loadResults(filterUrl());
    });

    results.addEventListener('click', (event) => {
        const link = event.target.closest('nav a');
        if (!link || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
        event.preventDefault();
        loadResults(new URL(link.href));
    });

    // Restore both the controls and results when navigating browser history.
    window.addEventListener('popstate', () => {
        const url = new URL(window.location.href);
        for (const element of filters.elements) {
            if (element.name) element.value = url.searchParams.get(element.name) ?? (element.name === 'sort' ? 'date_desc' : '');
        }
        loadResults(url, 'none');
    });
}

const eventDate = document.querySelector('[data-event-date]');
const dateWarning = document.querySelector('[data-event-date-warning]');
if (eventDate instanceof HTMLInputElement && dateWarning) {
    const validateEventDate = () => {
        const isPast = Boolean(eventDate.value
            && eventDate.value < eventDate.dataset.today
            && eventDate.value !== eventDate.dataset.originalDate);
        dateWarning.classList.toggle('hidden', !isPast);
        eventDate.setCustomValidity(isPast ? 'Choose today or a future date.' : '');
        eventDate.setAttribute('aria-invalid', String(isPast));
    };
    eventDate.addEventListener('input', validateEventDate);
    eventDate.addEventListener('change', validateEventDate);
    validateEventDate();
}

const duration = document.querySelector('[data-duration-preview]');

if (duration) {
    const timeParts = (prefix) => ['hour', 'minute', 'period'].map((part) => document.getElementById(`${prefix}_${part}`));
    const start = timeParts('start');
    const end = timeParts('end');
    const minutes = ([hour, minute, period]) => {
        if (!hour?.value || !minute?.value || !period?.value) return null;
        return (Number(hour.value) % 12 + (period.value === 'PM' ? 12 : 0)) * 60 + Number(minute.value);
    };
    const updateDuration = () => {
        const startMinutes = minutes(start);
        const endMinutes = minutes(end);
        if (startMinutes === null || endMinutes === null) {
            duration.textContent = 'Choose start and end times to see the duration.';
            return;
        }
        const difference = endMinutes - startMinutes;
        duration.textContent = difference > 0
            ? `Duration: ${Math.floor(difference / 60)}h ${difference % 60}m`
            : 'End time must be later than start time.';
    };
    [...start, ...end].forEach((part) => part?.addEventListener('change', updateDuration));
    updateDuration();
}

const eventForm = document.querySelector('#start_hour')?.closest('form');
if (eventForm) {
    const snapshot = () => new URLSearchParams(new FormData(eventForm)).toString();
    const initial = snapshot();
    let submitting = false;
    eventForm.addEventListener('submit', () => { submitting = true; });
    window.addEventListener('beforeunload', (event) => {
        if (!submitting && snapshot() !== initial) {
            event.preventDefault();
            event.returnValue = '';
        }
    });
}
