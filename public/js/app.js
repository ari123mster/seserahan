// Ticking an item saves in the background and swaps in the fresh list, so a long list keeps its scroll position.
// Without JavaScript the same form posts normally and the server sends the browser back to that row.
document.addEventListener('submit', async (event) => {
    const form = event.target;

    if (form.dataset.confirm && !confirm(form.dataset.confirm)) {
        event.preventDefault();
        return;
    }

    if (!('async' in form.dataset)) {
        return;
    }

    event.preventDefault();
    const button = form.querySelector('button');

    if (button.getAttribute('aria-busy') === 'true') {
        return;
    }
    button.setAttribute('aria-busy', 'true');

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
        document.getElementById('konten').replaceChildren(...fresh.getElementById('konten').childNodes);
        // The swap replaces every row, so only the box that was just used gets the "is-fresh" tick animation.
        const swapped = document.getElementById(button.id);
        swapped?.classList.add('is-fresh');
        swapped?.focus();
    } catch {
        // Expired session, lost connection, unexpected page: let the browser do the plain post and show what the server says.
        form.submit();
    }
});
