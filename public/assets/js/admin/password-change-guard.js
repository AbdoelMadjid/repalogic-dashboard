/** Global reminder for accounts that must change their initial/reset password. */
document.addEventListener('click', function(event) {
    const config = window.PasswordChangeGuardConfig;
    if (!config?.required) return;

    const link = event.target.closest('a[href]');
    if (!link || link.hasAttribute('data-password-change-guard-ignore')) return;
    if (link.hasAttribute('download')) return;

    let targetUrl;
    try {
        targetUrl = new URL(link.href, window.location.href);
    } catch (error) {
        return;
    }

    if (targetUrl.origin !== window.location.origin) return;
    if (targetUrl.protocol !== 'http:' && targetUrl.protocol !== 'https:') return;
    if (targetUrl.pathname === window.location.pathname && targetUrl.hash && !targetUrl.search) return;
    if (targetUrl.href === config.logoutUrl || targetUrl.pathname.endsWith('/logout')) return;

    const passwordUrl = new URL(config.passwordUrl, window.location.origin);
    if (targetUrl.pathname === passwordUrl.pathname && targetUrl.searchParams.get('tab') === 'password') return;

    event.preventDefault();
    event.stopPropagation();

    if (typeof window.showConfirm !== 'function') {
        window.location.assign(config.passwordUrl);
        return;
    }

    window.showConfirm({
        title: 'Password perlu diganti',
        text: 'Akun Anda masih menggunakan password awal atau password hasil reset. Ganti sekarang untuk mengamankan akun.',
        icon: 'warning',
        isDanger: false,
        confirmButtonText: 'Ya, ganti password',
        cancelButtonText: 'Tidak sekarang',
        showCancelButton: true
    }).then(function(result) {
        if (result.isConfirmed) {
            window.location.assign(config.passwordUrl);
        } else if (result.dismiss === 'cancel') {
            window.location.assign(targetUrl.href);
        }
    });
}, true);
