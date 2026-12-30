// Everything here is an enhancement: without this file the list still ticks, saves and deletes through plain form posts.

const konten = () => document.getElementById('konten');
const categories = () => document.querySelectorAll('[data-category]');

// Remembering a choice is a convenience. A browser that blocks storage throws on every access, and folding,
// filtering and switching views must keep working there; the choice then just lasts for this page.
function remember(save) {
    try {
        save();
    } catch {
        // Nothing to recover: the choice is already applied to the page.
    }
}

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

// What each form posted last, so a value corrected while that post is still out is noticed.
const sent = new WeakMap();
// True while the list is being replaced: Chrome fires change and focusout on a focused box as it is removed, which would post half-typed digits.
let swapping = false;

const amountOf = (form) => form.querySelector('.amount-input')?.value;

async function saveInPlace(form) {
    if (form.getAttribute('aria-busy') === 'true') {
        // The box was corrected before the first save came back: post once more afterwards instead of dropping the correction.
        form.toggleAttribute('data-again', amountOf(form) !== sent.get(form));
        return;
    }
    form.setAttribute('aria-busy', 'true');
    sent.set(form, amountOf(form));

    try {
        const response = await fetch(form.action, {
            method: 'POST',
            body: new FormData(form),
            headers: { Accept: 'text/html' },
        });
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }

        if (form.hasAttribute('data-again')) {
            form.removeAttribute('data-again');
            form.removeAttribute('aria-busy');
            saveInPlace(form);
            return;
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
    // Someone who saved one amount by tabbing on is already typing in the next box, or kept typing in the same one
    // after Enter; the swap must not eat those keystrokes.
    const typing = active?.matches?.('.amount-input') && (!form.contains(active) || active.value !== sent.get(form))
        ? { value: active.value, start: active.selectionStart, end: active.selectionEnd }
        : null;

    swapping = true;
    konten().replaceChildren(...fresh.childNodes);
    swapping = false;
    restoreView();

    let focused = active?.id ? document.getElementById(active.id) : null;
    if (focused && typing) {
        focused.value = typing.value;
        focused.setSelectionRange(typing.start, typing.end);
    }
    if (focused?.closest('[hidden]')) {
        // The ticked row left the filtered view: carry on from the nearest row still showing instead of dropping focus.
        focused = nearestVisibleCheck(focused);
    }
    focused?.focus({ preventScroll: true });

    // Every row was replaced, so only the box that was just used gets the tick animation.
    if (ticked) {
        document.getElementById(ticked)?.classList.add('is-fresh');
    }

    document.querySelector('.stamp-error')?.scrollIntoView({ block: 'center' });
    celebrate(completeBefore);
}

function nearestVisibleCheck(from) {
    const boxes = [...document.querySelectorAll('.check')];
    const showing = (box) => !box.closest('[hidden]');
    const index = boxes.indexOf(from);

    return boxes.slice(index + 1).find(showing) ?? boxes.slice(0, index).reverse().find(showing) ?? null;
}

/* Amounts typed into the list: leaving the box saves, Escape puts the old value back.
 * Compared against the saved value on focusout rather than listening for change: a value the swap put back
 * into the box by script never fires change. */

document.addEventListener('focusout', (event) => {
    const input = event.target;
    if (!swapping && input.matches?.('.amount-input') && input.value !== input.defaultValue) {
        input.form.requestSubmit();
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
        remember(() => localStorage.setItem(FOLD_CHOICES, JSON.stringify({ ...foldChoices(), [section.id]: open })));
        return;
    }

    const isi = event.target.closest('.isi-harga');
    if (isi) {
        openAmounts(isi.closest('tr'));
        return;
    }

    // "Mulai isi budget": the first item's budget box, its list opened and the filter cleared if either hid it.
    const start = event.target.closest('[data-mulai-budget]');
    if (start) {
        const row = document.querySelector(start.getAttribute('href'));
        if (row) {
            event.preventDefault();
            if (row.hidden) {
                setView({ show: 'semua', query: '' });
            }
            reveal(start.getAttribute('href'));
            row.scrollIntoView({ block: 'center' });
            openAmounts(row);
        }
        return;
    }

    if (event.target.closest('.boxes-more')) {
        boxesOpen = !boxesOpen;
        applyBoxes();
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
    remember(() => sessionStorage.setItem(VIEW, JSON.stringify(view)));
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
        // The fold button goes with it: folding could not stick while matches are forced open.
        section.hidden = filtering && visible === 0;
        section.classList.toggle('is-filtered', filtering);
        const fold = section.querySelector('.fold');
        if (fold) {
            fold.hidden = filtering;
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
    if (event.target.matches('[data-upload] input[type="file"]')) {
        showChosenPhoto(event.target);
    }

    if (event.target.name === 'tampil') {
        setView({ show: event.target.value });
    }

    if (event.target.name === 'tampilan') {
        document.documentElement.dataset.tampilan = event.target.value;
        remember(() => localStorage.setItem(LAYOUT, event.target.value));
    }
});

/* List or cards
 * The same rows drawn two ways by CSS, switched on <html data-tampilan>. The layout applies the saved choice
 * before first paint; the server always sends the switch on "Daftar", so after every save it is set from there again. */

const LAYOUT = 'seserahan:tampilan';

function applyLayout() {
    const radios = document.querySelectorAll('input[name="tampilan"]');
    if (radios.length === 0) {
        return;
    }
    radios[0].closest('.filter').hidden = false;

    // Anything but "kartu" draws as the list, so an unknown saved value must tick "Daftar" too.
    const layout = document.documentElement.dataset.tampilan === 'kartu' ? 'kartu' : 'daftar';
    for (const radio of radios) {
        radio.checked = radio.value === layout;
    }
}

function restoreView() {
    applyFolds();
    applyFilter();
    applyLayout();
    applyAmountButtons();
    applyBoxes();
}

/* Amounts on a phone
 * An item with neither amount shows one "+ Budget" button beside its name in place of two empty boxes; a tap opens them.
 * Rows opened by hand stay open across the swap after a save, so a box being typed in does not vanish under the cursor. */

const openRows = new Set();

function applyAmountButtons() {
    for (const button of document.querySelectorAll('.isi-harga')) {
        button.hidden = false;
    }
    for (const id of openRows) {
        document.getElementById(id)?.classList.add('is-open');
    }
}

function openAmounts(row) {
    openRows.add(row.id);
    row.classList.add('is-open');
    row.querySelector('.c-budget .amount-input').focus({ preventScroll: true });
}

/* "Kotak hantaran" on a phone: the first four boxes and a button for the rest. The choice outlives the swap after a save. */

let boxesOpen = false;

function applyBoxes() {
    const more = document.querySelector('.boxes-more');
    if (!more) {
        return;
    }
    more.hidden = false;
    more.setAttribute('aria-expanded', String(boxesOpen));
    more.textContent = boxesOpen ? more.dataset.less : more.dataset.more;
    document.getElementById(more.getAttribute('aria-controls')).classList.toggle('is-short', !boxesOpen);
}

/* Choosing a photo on the item form: "Pilih foto" names the file and the picture shows before anything is saved.
 * Clearing the choice puts back the saved photo, or nothing. */

let preview = document.querySelector('[data-photo-preview]');
const saved = { src: preview?.getAttribute('src'), alt: preview?.alt };
let previewUrl = null;

for (const upload of document.querySelectorAll('[data-upload]')) {
    upload.classList.add('is-ready');
    for (const part of upload.querySelectorAll('[hidden]')) {
        part.hidden = false;
    }
}

function showChosenPhoto(input) {
    const upload = input.closest('[data-upload]');
    const name = upload.querySelector('.upload-name');
    const file = input.files[0];

    name.textContent = file ? file.name : name.dataset.empty;
    upload.classList.toggle('is-chosen', Boolean(file));

    if (previewUrl) {
        URL.revokeObjectURL(previewUrl);
    }
    previewUrl = file ? URL.createObjectURL(file) : null;

    // An item without a photo yet gets its preview box on the first choice, in the spot the saved photo would take.
    if (!preview) {
        preview = Object.assign(document.createElement('img'), { className: 'photo-now', width: 96, height: 96 });
        input.closest('fieldset').querySelector('legend').after(preview);
    }

    if (previewUrl) {
        preview.src = previewUrl;
        preview.alt = 'Pratinjau foto yang dipilih';
    } else if (saved.src) {
        preview.src = saved.src;
        preview.alt = saved.alt;
    } else {
        preview.removeAttribute('src');
    }
    preview.hidden = !preview.hasAttribute('src');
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
        // Only the seserahan lists are hantaran boxes (they are the ones that fold); the mahar list is just a list.
        const name = section.querySelector('h2').textContent.trim();
        toast(section.querySelector('.fold') ? `Kotak hantaran ${name} lengkap` : `${name} lengkap`);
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

function initialTile(image) {
    const tile = document.createElement('span');
    tile.className = 'thumb thumb-empty';
    tile.setAttribute('aria-hidden', 'true');
    tile.textContent = image.dataset.initial;
    image.replaceWith(tile);
}

document.addEventListener('error', (event) => {
    if (event.target instanceof HTMLImageElement && event.target.classList.contains('thumb')) {
        initialTile(event.target);
    }
}, true);

restoreView();
reveal(location.hash);

// A dead link can fail before this deferred script is listening; those images are already complete with no pixels.
for (const image of document.querySelectorAll('img.thumb')) {
    if (image.complete && image.naturalWidth === 0) {
        initialTile(image);
    }
}
