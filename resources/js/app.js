const root = document.documentElement;
const themeToggle = document.querySelector('[data-theme-toggle]');
const themeLabel = document.querySelector('[data-theme-label]');
const sidebar = document.querySelector('#sidebar');
const sidebarScrim = document.querySelector('.sidebar-scrim');

const savedTheme = window.localStorage.getItem('reading-room-theme');
if (savedTheme === 'dark' || savedTheme === 'light') {
    root.dataset.theme = savedTheme;
}

function updateThemeLabel() {
    if (themeLabel) {
        themeLabel.textContent = root.dataset.theme === 'dark' ? 'Light appearance' : 'Dark appearance';
    }
}

function setSidebarOpen(isOpen) {
    sidebar?.classList.toggle('is-open', isOpen);
    sidebarScrim?.classList.toggle('is-visible', isOpen);
    document.body.classList.toggle('sidebar-open', isOpen);
}

updateThemeLabel();

themeToggle?.addEventListener('click', () => {
    root.dataset.theme = root.dataset.theme === 'dark' ? 'light' : 'dark';
    window.localStorage.setItem('reading-room-theme', root.dataset.theme);
    updateThemeLabel();
});

document.querySelector('[data-sidebar-toggle]')?.addEventListener('click', () => setSidebarOpen(true));
document.querySelector('[data-sidebar-close]')?.addEventListener('click', () => setSidebarOpen(false));

document.querySelectorAll('[data-password-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
        const input = document.getElementById(button.dataset.passwordToggle);
        if (!input) {
            return;
        }

        const showPassword = input.type === 'password';
        input.type = showPassword ? 'text' : 'password';
        button.textContent = showPassword ? 'Hide' : 'Show';
        button.setAttribute('aria-label', `${showPassword ? 'Hide' : 'Show'} password`);
    });
});

document.querySelectorAll('[data-cover-input]').forEach((input) => {
    input.addEventListener('change', () => {
        const file = input.files?.[0];
        const preview = document.querySelector('[data-cover-preview]');
        if (!file || !preview) {
            return;
        }

        if (preview.dataset.objectUrl) {
            URL.revokeObjectURL(preview.dataset.objectUrl);
        }

        const objectUrl = URL.createObjectURL(file);
        preview.dataset.objectUrl = objectUrl;
        preview.src = objectUrl;
        preview.hidden = false;
    });
});

document.querySelectorAll('[data-cover-image]').forEach((image) => {
    image.addEventListener('error', () => {
        image.hidden = true;
        image.nextElementSibling?.removeAttribute('hidden');
    }, { once: true });

    if (image.complete && image.naturalWidth === 0) {
        image.dispatchEvent(new Event('error'));
    }
});

document.querySelectorAll('[data-toast]').forEach((toast) => {
    const dismiss = () => {
        toast.classList.add('toast-dismissed');
        window.setTimeout(() => toast.remove(), 220);
    };

    toast.querySelector('[data-toast-close]')?.addEventListener('click', dismiss);
    window.setTimeout(dismiss, 6500);
});

const previewDialog = document.querySelector('[data-preview-dialog]');
const previewTitle = previewDialog?.querySelector('[data-preview-title]');
const previewAuthor = previewDialog?.querySelector('[data-preview-author]');
const previewDescription = previewDialog?.querySelector('[data-preview-description]');
const previewMeta = previewDialog?.querySelector('[data-preview-meta]');
const previewFullLink = previewDialog?.querySelector('[data-preview-full-link]');

document.querySelectorAll('[data-book-preview]').forEach((button) => {
    button.addEventListener('click', () => {
        if (!previewDialog) {
            return;
        }

        if (previewTitle) previewTitle.textContent = button.dataset.title ?? '';
        if (previewAuthor) previewAuthor.textContent = button.dataset.author ?? '';
        if (previewDescription) previewDescription.textContent = button.dataset.description ?? 'No description available.';
        if (previewMeta) previewMeta.textContent = button.dataset.meta ?? '';
        if (previewFullLink) previewFullLink.href = button.dataset.url ?? '#';
        previewDialog.showModal();
    });
});

previewDialog?.querySelectorAll('[data-preview-close]').forEach((button) => {
    button.addEventListener('click', () => previewDialog.close());
});

previewDialog?.addEventListener('click', (event) => {
    if (event.target === previewDialog) {
        previewDialog.close();
    }
});

document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!window.confirm(form.dataset.confirm)) {
            event.preventDefault();
        }
    });
});

document.querySelectorAll('form[data-loading-state]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (event.defaultPrevented) {
            return;
        }

        const submitButton = form.querySelector('button[type="submit"]');
        if (!submitButton || submitButton.disabled) {
            return;
        }

        submitButton.disabled = true;
        submitButton.classList.add('is-loading');
        submitButton.setAttribute('aria-busy', 'true');
        submitButton.dataset.originalLabel = submitButton.textContent.trim();
        submitButton.textContent = 'Saving…';
    });
});

document.querySelectorAll('[data-catalog-view]').forEach((button) => {
    button.addEventListener('click', () => {
        const grid = document.querySelector('[data-book-grid]');
        if (!grid) {
            return;
        }

        const isList = button.dataset.catalogView === 'list';
        grid.classList.toggle('is-list', isList);
        document.querySelectorAll('[data-catalog-view]').forEach((viewButton) => {
            viewButton.setAttribute('aria-pressed', String(viewButton === button));
        });
        window.localStorage.setItem('reading-room-catalog-view', isList ? 'list' : 'grid');
    });
});

const bookGrid = document.querySelector('[data-book-grid]');
if (bookGrid && window.localStorage.getItem('reading-room-catalog-view') === 'list') {
    bookGrid.classList.add('is-list');
    document.querySelector('[data-catalog-view="list"]')?.setAttribute('aria-pressed', 'true');
    document.querySelector('[data-catalog-view="grid"]')?.setAttribute('aria-pressed', 'false');
}
