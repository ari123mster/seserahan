// Everything here is an enhancement: without this file the list still ticks, saves and deletes through plain form posts.

const konten = () => document.getElementById('konten');
const categories = () => document.querySelectorAll('[data-category]');

/* Saving without leaving the list
 * Ticking an item or typing an amount posts in the background and swaps in the fresh list,
 * so a long list keeps its scroll position and the totals follow at once. */

document.addEventListener('submit', (event) => {
    const form = event.target;

    if (form.dataset.confirm && !confirm(form.dataset.confirm)) {
        event.preventDefault();
        return;
    }

    if ('filter' in form.dataset) {
        event.preventDefault();
        return;
    }

    if ('async' in form.dataset) {
        event.preventDefault();
        saveInPlace(form);
    }
});

async function saveInPlace(form) {
    if (form.getAttribute('aria-busy') === 'true') {
        return;
    }
    form.setAttribute('aria-busy', 'true');

    try {
        const response = await fetch(form.action, {
            method: 'POST',
            body: new FormData(form),
            headers: { Accept: 'text/html' },
        });
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }

        const fresh = new DOMParser().parseFromString(await response.text(), 'text/html');
        swap(fresh.getElementById('konten'), form);
    } catch {
        // Expired session, lost connection, unexpected page: let the browser do the plain post and show what the server says.
        form.submit();
    }
}

function swap(fresh, form) {
    const completeBefore = completeIds();
    const active = document.activeElement;
    const ticked = form.querySelector('.check')?.id;
    // Someone who saved one amount by tabbing on is already typing in the next box; the swap must not eat those keystrokes.
    const typing = active?.matches?.('.amount-input') && !form.contains(active)
        ? { value: active.value, start: active.selectionStart, end: active.selectionEnd }
        : null;

    konten().replaceChildren(...fresh.childNodes);
    restoreView();

    const focused = active?.id ? document.getElementById(active.id) : null;
    if (focused && typing) {
        focused.value = typing.value;
        focused.setSelectionRange(typing.start, typing.end);
    }
    focused?.focus({ preventScroll: true });

    // Every row was replaced, so only the box that was just used gets the tick animation.
    if (ticked) {
        document.getElementById(ticked)?.classList.add('is-fresh');
    }

    document.querySelector('.stamp-error')?.scrollIntoView({ block: 'center' });
    celebrate(completeBefore);
}

/* Amounts typed into the list: leaving the box saves, Escape puts the old value back. */

document.addEventListener('change', (event) => {
    if (event.target.matches('.amount-input')) {
        event.target.form.requestSubmit();
    }
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && event.target.matches?.('.amount-input')) {
        event.target.value = event.target.defaultValue;
        event.target.blur();
    }
});

/* Folding a category
 * A list whose items are all bought starts folded. What the owner folds or opens by hand is remembered
 * on this device and wins over that default. */

const FOLD_CHOICES = 'seserahan:lipat';
const folds = new Map();

function foldChoices() {
    try {
        return JSON.parse(localStorage.getItem(FOLD_CHOICES)) ?? {};
    } catch {
        return {};
    }
}

function setFold(section, open) {
    section.querySelector('.fold').setAttribute('aria-expanded', String(open));
    section.querySelector('.card-body').hidden = !open;
}

function applyFolds() {
    const choices = foldChoices();

    for (const section of categories()) {
        const button = section.querySelector('.fold');
        if (!button) {
            continue;
        }
        button.hidden = false;

        if (!folds.has(section.id)) {
            folds.set(section.id, section.id in choices ? choices[section.id] : section.dataset.complete !== '1');
        }
        setFold(section, folds.get(section.id));
    }
}

function reveal(hash) {
    const target = hash.length > 1 ? document.getElementById(hash.slice(1)) : null;
    const section = target?.closest('[data-category]');

    if (section?.querySelector('.fold') && !folds.get(section.id)) {
        folds.set(section.id, true);
        setFold(section, true);
        target.scrollIntoView();
    }
}

document.addEventListener('click', (event) => {
    const button = event.target.closest('.fold');
    if (button) {
        const section = button.closest('[data-category]');
        const open = button.getAttribute('aria-expanded') !== 'true';

        folds.set(section.id, open);
        setFold(section, open);
        localStorage.setItem(FOLD_CHOICES, JSON.stringify({ ...foldChoices(), [section.id]: open }));
        return;
    }

    // A "Kotak hantaran" link to a folded list opens it; the hash may not change, so hashchange alone would miss it.
    const jump = event.target.closest('a[href^="#kategori-"]');
    if (jump) {
        reveal(jump.getAttribute('href'));
    }

    if (event.target.closest('[data-filter-reset]')) {
        setView({ show: 'semua', query: '' });
    }
});

window.addEventListener('hashchange', () => reveal(location.hash));

/* Filter and search
 * Done in the browser on the rows already on the page. The choice is kept for this tab, per list. */

const VIEW = `seserahan:tampil:${location.pathname}`;
let view = { show: 'semua', query: '' };

try {
    view = { ...view, ...JSON.parse(sessionStorage.getItem(VIEW)) };
} catch {
    // Unreadable saved choice: start from "Semua".
}

function setView(next) {
    view = { ...view, ...next };
    sessionStorage.setItem(VIEW, JSON.stringify(view));
    applyFilter();
}

function matches(row, words) {
    const pending = row.dataset.checked === '0';
    const shown = view.show === 'semua'
        || (view.show === 'belum' && pending)
        || (view.show === 'dekat' && pending && row.dataset.time === 'dekat');

    return shown && row.dataset.search.includes(words);
}

function applyFilter() {
    const form = document.querySelector('[data-filter]');
    if (!form) {
        return;
    }
    form.hidden = false;
    form.elements.tampil.value = view.show;
    if (form.elements.cari.value !== view.query) {
        form.elements.cari.value = view.query;
    }

    const words = view.query.trim().toLowerCase();
    const filtering = view.show !== 'semua' || words !== '';
    let total = 0;

    for (const section of categories()) {
        let visible = 0;
        for (const row of section.querySelectorAll('tbody tr')) {
            row.hidden = !matches(row, words);
            visible += row.hidden ? 0 : 1;
        }
        total += visible;

        // A filtered list shows its matches whatever its fold state, and drops its "Jumlah" row, which sums every item.
        section.hidden = filtering && visible === 0;
        section.classList.toggle('is-filtered', filtering);
        if (section.querySelector('.fold')) {
            setFold(section, filtering || folds.get(section.id));
        }
    }

    document.querySelector('.filter-empty').hidden = !(filtering && total === 0);
}

document.addEventListener('input', (event) => {
    if (event.target.id === 'cari') {
        setView({ query: event.target.value });
    }
});

document.addEventListener('change', (event) => {
    if (event.target.name === 'tampil') {
        setView({ show: event.target.value });
    }
});

function restoreView() {
    applyFolds();
    applyFilter();
}

/* A category that just became complete */

function completeIds() {
    return new Set([...document.querySelectorAll('[data-category][data-complete="1"]')].map((section) => section.id));
}

function celebrate(before) {
    for (const id of completeIds()) {
        if (before.has(id)) {
            continue;
        }

        const section = document.getElementById(id);
        const boxes = [section.querySelector('.kotak'), document.querySelector(`.breakdown a[href="#${id}"] .kotak`)];
        boxes.forEach((box) => box?.classList.add('is-celebrating'));
        toast(`Kotak hantaran ${section.querySelector('h2').textContent.trim()} lengkap`);
    }
}

let toastTimer;

function toast(message) {
    const element = document.querySelector('.toast');
    element.textContent = message;
    element.hidden = false;
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => (element.hidden = true), 4000);
}

/* A pasted image link that no longer loads falls back to the same initial tile as an item without a photo. */

document.addEventListener('error', (event) => {
    const image = event.target;
    if (!(image instanceof HTMLImageElement) || !image.classList.contains('thumb')) {
        return;
    }

    const tile = document.createElement('span');
    tile.className = 'thumb thumb-empty';
    tile.setAttribute('aria-hidden', 'true');
    tile.textContent = image.dataset.initial;
    image.replaceWith(tile);
}, true);

restoreView();
reveal(location.hash);
