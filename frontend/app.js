const API_URL    = 'http://localhost:8000/autosuggest';
const MIN_CHARS  = 2;
const DEBOUNCE_MS = 300;

const input  = document.getElementById('search-input');
const list   = document.getElementById('results-list');
const status = document.getElementById('status-message');

let debounceTimer = null;
let activeIndex   = -1;

function debounce(fn, delay) {
    return (...args) => {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => fn(...args), delay);
    };
}

function badgeClass(category) {
    return 'badge badge-' + category.toLowerCase();
}

function renderResults(results, query) {
    list.innerHTML = '';
    activeIndex = -1;

    if (results.length === 0) {
        status.textContent = `No category found for "${query}".`;
        list.classList.add('hidden');
        return;
    }

    status.textContent = '';

    results.forEach((result) => {
        const li = document.createElement('li');
        li.setAttribute('role', 'option');

        const badge = document.createElement('span');
        badge.className = badgeClass(result.category);
        badge.textContent = result.category;

        const text = document.createTextNode(result.message);

        li.appendChild(badge);
        li.appendChild(text);

        li.addEventListener('mousedown', () => selectResult(result));

        list.appendChild(li);
    });

    list.classList.remove('hidden');
}

function selectResult(result) {
    input.value        = result.item;
    status.textContent = result.message;
    closeList();
}

function closeList() {
    list.classList.add('hidden');
    list.innerHTML = '';
    activeIndex    = -1;
}

async function fetchSuggestions(query) {
    try {
        const res  = await fetch(`${API_URL}?query=${encodeURIComponent(query)}`);
        const data = await res.json();
        renderResults(data.results ?? [], query);
    } catch {
        status.textContent = 'Could not reach the API.';
        closeList();
    }
}

const debouncedFetch = debounce(fetchSuggestions, DEBOUNCE_MS);

input.addEventListener('input', () => {
    const query = input.value.trim();

    if (query.length < MIN_CHARS) {
        closeList();
        status.textContent = query.length > 0 ? 'Keep typing…' : '';
        return;
    }

    debouncedFetch(query);
});

// Keyboard navigation
input.addEventListener('keydown', (e) => {
    const items = list.querySelectorAll('li');
    if (!items.length) return;

    if (e.key === 'ArrowDown') {
        e.preventDefault();
        activeIndex = Math.min(activeIndex + 1, items.length - 1);
    } else if (e.key === 'ArrowUp') {
        e.preventDefault();
        activeIndex = Math.max(activeIndex - 1, 0);
    } else if (e.key === 'Enter' && activeIndex >= 0) {
        e.preventDefault();
        items[activeIndex].dispatchEvent(new MouseEvent('mousedown'));
        return;
    } else if (e.key === 'Escape') {
        closeList();
        return;
    }

    items.forEach((li, i) => li.classList.toggle('active', i === activeIndex));
    items[activeIndex]?.scrollIntoView({ block: 'nearest' });
});

document.addEventListener('click', (e) => {
    if (!e.target.closest('.search-container')) {
        closeList();
    }
});
