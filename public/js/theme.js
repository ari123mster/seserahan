// Light or dark is a choice per device; the colour theme belongs to the wedding and is saved by the form it sits in.
{
    const root = document.documentElement;
    const chrome = document.querySelector('meta[name="theme-color"]');
    const toggle = document.querySelector('[data-mode-toggle]');

    if (toggle) {
        toggle.hidden = false;
        toggle.setAttribute('aria-pressed', String(root.dataset.mode === 'dark'));

        toggle.addEventListener('click', () => {
            const mode = root.dataset.mode === 'dark' ? 'light' : 'dark';
            root.dataset.mode = mode;
            toggle.setAttribute('aria-pressed', String(mode === 'dark'));
            chrome.content = chrome.dataset[mode];

            // Last, and allowed to fail: a browser that blocks storage still switches, it just forgets on the next page.
            try {
                localStorage.setItem('seserahan:mode', mode);
            } catch {
                // Nothing to recover: the mode is already applied.
            }
        });
    }

    // Picking a theme in the form shows it at once, before saving; leaving the page without saving brings the saved one back.
    document.addEventListener('change', (event) => {
        if (event.target.name === 'theme') {
            root.dataset.theme = event.target.value;
        }
    });

    // The form can come back with a theme ticked that is not the saved one (another field failed validation,
    // or the browser restored the form): wear what is ticked, as if it had just been picked.
    const picked = document.querySelector('input[name="theme"]:checked');
    if (picked) {
        root.dataset.theme = picked.value;
    }

    // A page brought back by the Back button is a frozen copy: none of the scripts run again, so it would show the
    // mode, layout and theme from before they were changed on the next page. Loading it afresh is the simplest way to be current.
    window.addEventListener('pageshow', (event) => {
        if (event.persisted) {
            location.reload();
        }
    });
}
