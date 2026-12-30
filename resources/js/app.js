const root = document.documentElement;
root.classList.add('js');

/* Light and dark */
const themeButton = document.querySelector('[data-theme-toggle]');
themeButton.hidden = false;
themeButton.addEventListener('click', () => {
    root.dataset.theme = root.dataset.theme === 'light' ? 'dark' : 'light';
    try {
        localStorage.setItem('theme', root.dataset.theme);
    } catch {
        // Storage can be blocked. The theme still applies to this page.
    }
});

/* Small-screen menu */
const menu = document.querySelector('#menu');
const menuButton = document.querySelector('[data-menu-toggle]');
if (menu.children.length) {
    menuButton.hidden = false;
    menuButton.addEventListener('click', () => {
        const open = menu.toggleAttribute('data-open');
        menuButton.setAttribute('aria-expanded', open);
    });
}

/* Résumé */
const printButton = document.querySelector('[data-print]');
if (printButton) {
    printButton.hidden = false;
    printButton.addEventListener('click', () => window.print());
}

/* Swap the page for the JSON it was built from */
const jsonToggle = document.querySelector('[data-json-toggle]');
if (jsonToggle) {
    const page = document.querySelector('[data-page]');
    const panel = document.querySelector('[data-response]');
    const status = document.querySelector('[data-response-status]');
    const body = document.querySelector('[data-response-body]');

    jsonToggle.setAttribute('role', 'button');
    jsonToggle.setAttribute('aria-pressed', 'false');

    const show = (json) => {
        page.hidden = json;
        panel.hidden = !json;
        jsonToggle.setAttribute('aria-pressed', json);
        jsonToggle.textContent = json ? 'View as page' : 'View as JSON';
        window.scrollTo(0, 0);
    };

    const load = async () => {
        const started = performance.now();
        const response = await fetch(jsonToggle.href);
        const text = await response.text();
        const time = Math.round(performance.now() - started);
        status.textContent = `GET ${new URL(jsonToggle.href).pathname} returned ${response.status} in ${time} ms`;
        body.replaceChildren(...highlight(text));
    };

    jsonToggle.addEventListener('click', async (event) => {
        if (event.metaKey || event.ctrlKey || event.shiftKey) return;
        event.preventDefault();
        if (!panel.hidden) return show(false);
        try {
            await load();
            show(true);
        } catch {
            window.location.href = jsonToggle.href;
        }
    });

    jsonToggle.addEventListener('keydown', (event) => {
        if (event.key === ' ') {
            event.preventDefault();
            jsonToggle.click();
        }
    });
}

function* highlight(json) {
    const token = /("(?:\\.|[^"\\])*")(\s*:)?|\b(?:true|false|null|-?\d+(?:\.\d+)?)\b/g;
    let last = 0;
    for (const match of json.matchAll(token)) {
        yield document.createTextNode(json.slice(last, match.index));
        const span = document.createElement('span');
        span.className = match[2] ? 'tok-key' : match[1] ? 'tok-string' : 'tok-other';
        span.textContent = match[0];
        yield span;
        last = match.index + match[0].length;
    }
    yield document.createTextNode(json.slice(last));
}
