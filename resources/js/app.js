const root = document.documentElement;
root.classList.add('js');

const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;

/* Day and night */
const themeButton = document.querySelector('[data-theme-toggle]');
themeButton.hidden = false;
themeButton.addEventListener('click', () => {
    root.dataset.theme = root.dataset.theme === 'night' ? 'day' : 'night';
    try {
        localStorage.setItem('sky', root.dataset.theme);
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

/* Copy the email address */
document.querySelectorAll('[data-copy]').forEach((button) => {
    if (!navigator.clipboard) return;
    button.hidden = false;
    button.addEventListener('click', async () => {
        try {
            await navigator.clipboard.writeText(button.dataset.copy);
            button.textContent = 'Copied';
        } catch {
            button.textContent = 'Couldn’t copy';
        }
        setTimeout(() => (button.textContent = 'Copy'), 2000);
    });
});

/* Bring sections in as they are scrolled to. Anything already on screen is left alone. */
if (!calm && 'IntersectionObserver' in window) {
    const observer = new IntersectionObserver((entries) => {
        entries.filter((entry) => entry.isIntersecting).forEach((entry, i) => {
            entry.target.style.setProperty('--wait', `${i * 0.08}s`);
            entry.target.classList.add('shown');
            observer.unobserve(entry.target);
            // Hand the element back to its own hover styles once it has arrived.
            setTimeout(() => entry.target.classList.remove('reveal', 'shown'), 800 + i * 80);
        });
    }, { rootMargin: '0px 0px -8% 0px' });

    document.querySelectorAll('.panel h2, .cards > li, .job, .tools li, .contact li, .portrait, .behind .art, .desk').forEach((element) => {
        if (element.getBoundingClientRect().top > innerHeight) {
            element.classList.add('reveal');
            observer.observe(element);
        }
    });
}

/* Drag to see the code behind the screen */
document.querySelectorAll('[data-xray]').forEach((screen) => {
    const slider = screen.querySelector('input');
    slider.addEventListener('input', () => {
        screen.dataset.used = '';
        screen.style.setProperty('--cut', `${slider.value}%`);
    });
});

/* Send a real request and show the path it takes */
const request = document.querySelector('[data-request]');
if (request) {
    const button = request.querySelector('button');
    const packet = request.querySelector('.packet');
    const status = request.querySelector('.request-status');
    const steps = [...request.querySelectorAll('li')];
    const wait = (ms) => new Promise((done) => setTimeout(done, ms));

    const move = async (step) => {
        const left = `${12.5 + step * 25}%`;
        if (!calm) {
            await packet.animate({ left }, { duration: 420, easing: 'ease-in-out', fill: 'forwards' }).finished;
        }
        packet.style.left = left;
        steps[step].classList.add('on');
        if (!calm) await wait(160);
    };

    const send = async () => {
        button.disabled = true;
        status.textContent = 'Sending';
        steps.forEach((step) => step.classList.remove('on'));

        const started = performance.now();
        const reply = fetch(request.dataset.request)
            .then(async (response) => {
                const size = (await response.blob()).size;
                return `${response.status} in ${Math.round(performance.now() - started)} ms, ${(size / 1024).toFixed(1)} KB`;
            })
            .catch(() => 'No reply. Check your connection and try again.');

        for (const step of [0, 1, 2, 3, 2, 1, 0]) await move(step);
        status.textContent = await reply;
        button.disabled = false;
    };

    request.hidden = false;
    button.addEventListener('click', send);
    // Runs once by itself, when it first comes into view.
    if (!calm && 'IntersectionObserver' in window) {
        const seen = new IntersectionObserver(([entry]) => {
            if (!entry.isIntersecting) return;
            seen.disconnect();
            setTimeout(() => button.disabled || send(), 700);
        }, { threshold: 0.6 });
        seen.observe(request);
    }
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
