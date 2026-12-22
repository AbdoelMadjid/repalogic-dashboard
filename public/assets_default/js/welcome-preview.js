(() => {
    const allowedUrl = (value, fallback) => {
        const url = (value || '').trim();
        return /^(https?:\/\/|\/|#|mailto:|tel:)/i.test(url) ? url : fallback;
    };

    window.addEventListener('message', (event) => {
        if (event.origin !== window.location.origin || event.source !== window.opener) return;
        if (event.data?.type !== 'repalogic-welcome-preview' || !event.data.data) return;

        const data = event.data.data;
        document.documentElement.lang = data.language || document.documentElement.lang;
        window.applyWelcomeLanguage?.();
        if (data.page_title !== undefined) document.title = data.page_title || document.title;

        const setMeta = (name, value) => {
            const element = document.querySelector(`meta[name="${name}"]`);
            if (element && value !== undefined) element.content = value;
        };
        setMeta('description', data.meta_description);
        setMeta('keywords', data.meta_keywords);
        setMeta('author', data.meta_author);

        const setText = (selector, value) => {
            const element = document.querySelector(selector);
            if (element && value !== undefined && value !== '') element.textContent = value;
        };
        setText('#hero .fw-semibold.text-muted.fst-italic', data.hero_eyebrow);
        setText('#hero h1', data.hero_title);
        setText('#hero p.mb-4', data.hero_description);

        const buttons = document.querySelectorAll('#hero .d-flex.gap-1 a');
        if (buttons[0]) {
            if (data.hero_primary_label) buttons[0].lastChild.textContent = data.hero_primary_label;
            buttons[0].href = allowedUrl(data.hero_primary_url, '#');
        }
        if (buttons[1]) {
            if (data.hero_secondary_label) buttons[1].lastChild.textContent = data.hero_secondary_label;
            buttons[1].href = allowedUrl(data.hero_secondary_url, 'https://wrapbootstrap.com/user/WebAppLayers/message');
        }

        const heroImage = document.querySelector('#hero img.rounded-top-4');
        if (heroImage) {
            if (data.hero_image_preview) heroImage.src = data.hero_image_preview;
            else if (data.clear_hero_image) heroImage.src = '/assets_default/images/dashboard-1.png';
            if (data.hero_image_alt !== undefined) heroImage.alt = data.hero_image_alt;
        }
        const favicon = document.querySelector('link[rel~="icon"]');
        if (favicon && data.favicon_preview) favicon.href = data.favicon_preview;
        else if (favicon && data.clear_favicon) favicon.href = '/assets_default/images/favicon.ico';

        const marker = document.createElement('div');
        marker.textContent = 'Pratinjau perubahan belum disimpan';
        marker.setAttribute('role', 'status');
        marker.style.cssText = 'position:fixed;z-index:2000;right:1rem;bottom:1rem;padding:.65rem 1rem;border-radius:.5rem;background:#0f172a;color:#fff;font:600 13px system-ui;box-shadow:0 4px 16px #0003';
        document.body.append(marker);
    }, { once: true });
})();
