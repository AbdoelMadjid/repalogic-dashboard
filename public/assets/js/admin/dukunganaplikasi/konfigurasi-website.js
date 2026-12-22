document.addEventListener('DOMContentLoaded', function () {
    const tabRoot = document.getElementById('welcomeConfigTabs');
    if (!tabRoot || !window.bootstrap?.Tab) return;

    const storageKey = 'repalogic_active_welcome_config_tab';
    const allowedTargets = [
        '#welcome-tab-logos',
        '#welcome-tab-identity',
        '#welcome-tab-sections',
        '#welcome-tab-footer',
    ];
    let savedTarget = null;
    try {
        savedTarget = localStorage.getItem(storageKey);
    } catch (error) {
        return;
    }
    if (allowedTargets.includes(savedTarget)) {
        const savedButton = tabRoot.querySelector(`[data-bs-target="${savedTarget}"]`);
        if (savedButton) bootstrap.Tab.getOrCreateInstance(savedButton).show();
    }

    tabRoot.addEventListener('shown.bs.tab', function (event) {
        const target = event.target.getAttribute('data-bs-target');
        if (allowedTargets.includes(target)) {
            try {
                localStorage.setItem(storageKey, target);
            } catch (error) {}
        }
    });

    const previewButton = document.getElementById('welcomePreviewButton');
    previewButton?.addEventListener('click', function () {
        const form = previewButton.closest('form');
        const previewWindow = window.open('/', '_blank');
        if (!form || !previewWindow) {
            window.showWarning?.('Izinkan pop-up untuk membuka pratinjau welcome.', 'Pratinjau tidak terbuka');
            return;
        }

        const readFile = (file) => new Promise((resolve) => {
            if (!file || file.size === 0) return resolve(null);
            const reader = new FileReader();
            reader.onload = () => resolve(reader.result);
            reader.onerror = () => resolve(null);
            reader.readAsDataURL(file);
        });

        previewWindow.addEventListener('load', async function () {
            const formData = new FormData(form);
            const data = Object.fromEntries(formData.entries());
            data.hero_image_preview = await readFile(form.querySelector('[name="hero_image"]')?.files?.[0]);
            data.favicon_preview = await readFile(form.querySelector('[name="welcome_favicon"]')?.files?.[0]);
            previewWindow.postMessage({ type: 'repalogic-welcome-preview', data }, window.location.origin);
        }, { once: true });
    });
});
