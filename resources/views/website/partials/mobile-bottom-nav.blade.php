@php
    $navStyle = $navStyle ?? 'default';
    if ($navStyle === 'education') {
        $mobileWebsiteItems = [
            ['title' => 'Home', 'icon' => 'ti ti-home', 'url' => route('education.home'), 'active' => request()->routeIs('education.home')],
            ['title' => 'Programs', 'icon' => 'ti ti-book', 'url' => route('education.programs'), 'active' => request()->routeIs('education.programs')],
            ['title' => 'Students', 'icon' => 'ti ti-users', 'url' => route('education.current-students'), 'active' => request()->routeIs('education.current-students')],
            ['title' => 'Events', 'icon' => 'ti ti-calendar-event', 'url' => route('education.events'), 'active' => request()->routeIs('education.events')],
            ['title' => 'Contacts', 'icon' => 'ti ti-phone', 'url' => route('education.contacts'), 'active' => request()->routeIs('education.contacts')],
            ['title' => 'Pages', 'icon' => 'ti ti-category', 'url' => '#', 'active' => false, 'children' => [
                ['title' => 'Programs', 'icon' => 'ti ti-book', 'url' => route('education.programs'), 'active' => request()->routeIs('education.programs')],
                ['title' => 'Future Students', 'icon' => 'ti ti-user-up', 'url' => route('education.future-students'), 'active' => request()->routeIs('education.future-students')],
                ['title' => 'Current Students', 'icon' => 'ti ti-users', 'url' => route('education.current-students'), 'active' => request()->routeIs('education.current-students')],
                ['title' => 'Faculty & Staff', 'icon' => 'ti ti-users-group', 'url' => route('education.faculty-and-staff'), 'active' => request()->routeIs('education.faculty-and-staff')],
                ['title' => 'Events', 'icon' => 'ti ti-calendar-event', 'url' => route('education.events'), 'active' => request()->routeIs('education.events')],
                ['title' => 'Alumni', 'icon' => 'ti ti-school', 'url' => route('education.alumni'), 'active' => request()->routeIs('education.alumni')],
                ['title' => 'Campus Life', 'icon' => 'ti ti-building-community', 'url' => route('education.campus-life'), 'active' => request()->routeIs('education.campus-life')],
                ['title' => 'Research', 'icon' => 'ti ti-microscope', 'url' => route('education.research'), 'active' => request()->routeIs('education.research')],
                ['title' => 'Apply', 'icon' => 'ti ti-file-pencil', 'url' => route('education.apply'), 'active' => request()->routeIs('education.apply')],
                ['title' => 'Contacts', 'icon' => 'ti ti-phone', 'url' => route('education.contacts'), 'active' => request()->routeIs('education.contacts')],
                ['title' => 'Help', 'icon' => 'ti ti-help', 'url' => route('education.help'), 'active' => request()->routeIs('education.help')],
            ]],
        ];
    } else {
        $websiteSections = isset($activeWebsiteSections)
            ? $activeWebsiteSections->where('show_in_nav', true)
            : collect();

        if ($websiteSections->isNotEmpty()) {
            $mobileWebsiteItems = $websiteSections->map(fn ($section, $index) => [
                'title' => $section->nav_title ?: $section->section_name,
                'icon' => ['ti ti-home', 'ti ti-settings', 'ti ti-sparkles', 'ti ti-credit-card', 'ti ti-star', 'ti ti-news', 'ti ti-mail'][$index % 7],
                'url' => '#' . ($section->target_id ?: $section->section_key),
                'active' => $index === 0,
            ])->all();
        } else {
            $mobileWebsiteItems = [
                ['title' => 'Home', 'icon' => 'ti ti-home', 'url' => '#hero', 'active' => true],
                ['title' => 'Services', 'icon' => 'ti ti-settings', 'url' => '#services', 'active' => false],
                ['title' => 'Features', 'icon' => 'ti ti-sparkles', 'url' => '#features', 'active' => false],
                ['title' => 'Plans', 'icon' => 'ti ti-credit-card', 'url' => '#plans', 'active' => false],
                ['title' => 'Contact', 'icon' => 'ti ti-mail', 'url' => '#contact', 'active' => false],
            ];
        }
    }

    $loginItem = [
        'title' => auth()->check() ? 'Dashboard' : 'Login',
        'icon' => auth()->check() ? '' : 'ti ti-login-2',
        'url' => auth()->check() ? route('dashboard') : (Route::has('login') ? route('login') : '#'),
    ];
@endphp

<nav class="website-mobile-bottom-nav website-mobile-bottom-nav--{{ $navStyle }}" aria-label="Navigasi halaman">
    @foreach ($mobileWebsiteItems as $item)
        @if (!empty($item['children']))
            <div class="website-mobile-bottom-nav__group{{ $item['active'] ? ' is-active' : '' }}">
                <button type="button" class="website-mobile-bottom-nav__item website-mobile-bottom-nav__toggle{{ $item['active'] ? ' is-active' : '' }}"
                    aria-expanded="false" aria-haspopup="true">
                    <i class="{{ $item['icon'] }}" aria-hidden="true"></i><span>{{ $item['title'] }}</span>
                </button>
                <div class="website-mobile-bottom-nav__submenu">
                    @foreach ($item['children'] as $child)
                        <a href="{{ $child['url'] }}" class="website-mobile-bottom-nav__submenu-item{{ $child['active'] ? ' is-active' : '' }}">
                            <i class="{{ $child['icon'] }}" aria-hidden="true"></i><span>{{ $child['title'] }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        @else
            <a href="{{ $item['url'] }}" class="website-mobile-bottom-nav__item{{ $item['active'] ? ' is-active' : '' }}"
                @if ($item['active']) aria-current="page" @endif>
                <i class="{{ $item['icon'] }}" aria-hidden="true"></i>
                <span>{{ $item['title'] }}</span>
            </a>
        @endif
    @endforeach
    <a href="{{ $loginItem['url'] }}" class="website-mobile-bottom-nav__item website-mobile-bottom-nav__login">
        <i class="{{ $loginItem['icon'] }}" aria-hidden="true"></i>
        <span>{{ $loginItem['title'] }}</span>
    </a>
</nav>

<style>
    .website-mobile-bottom-nav { display: none; }
    @media (max-width: 767.98px) {
        body { padding-bottom: calc(68px + env(safe-area-inset-bottom)); }
        .website-mobile-bottom-nav {
            position: fixed;
            inset: auto 0 0;
            z-index: 1100;
            display: grid;
            grid-auto-columns: 1fr;
            grid-auto-flow: column;
            min-height: 62px;
            padding: 6px 6px calc(6px + env(safe-area-inset-bottom));
            background: #fff;
            border-top: 1px solid rgba(30, 41, 59, .12);
            box-shadow: 0 -4px 18px rgba(30, 41, 59, .1);
        }
        .website-mobile-bottom-nav__item {
            display: flex;
            min-width: 0;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 3px;
            color: #77808d;
            text-align: center;
            text-decoration: none;
            font-size: 10px;
            line-height: 1.15;
        }
        .website-mobile-bottom-nav__item i { font-size: 21px; line-height: 1; }
        .website-mobile-bottom-nav__item span {
            max-width: 100%; overflow: hidden; padding: 0 2px;
            text-overflow: ellipsis; white-space: nowrap;
        }
        .website-mobile-bottom-nav__item.is-active { color: #6658dd; font-weight: 600; }
        .website-mobile-bottom-nav--education { background: #fff; }
        .website-mobile-bottom-nav--education .is-active { color: #2769a8; }
        .website-mobile-bottom-nav .website-mobile-bottom-nav__login {
            justify-self: stretch;
            margin-left: 2px;
            color: #fff;
            background: #6658dd;
            border-radius: 10px;
        }
        .website-mobile-bottom-nav--education .website-mobile-bottom-nav__login { background: #2769a8; }
        .website-mobile-bottom-nav .website-mobile-bottom-nav__login span { display: none; }
        .website-mobile-bottom-nav--education .website-mobile-bottom-nav__login span { display: inline; }
        .website-mobile-bottom-nav--education .website-mobile-bottom-nav__login i { display: none; }
        .website-mobile-bottom-nav__group { position: relative; display: flex; justify-content: center; }
        .website-mobile-bottom-nav__toggle { width: 100%; border: 0; background: transparent; font: inherit; cursor: pointer; }
        .website-mobile-bottom-nav__submenu {
            position: absolute; right: 0; bottom: calc(100% + 8px); display: none;
            min-width: 190px; max-width: min(280px, 82vw); max-height: 55vh; overflow-y: auto;
            padding: 6px; background: #fff; border: 1px solid rgba(30,41,59,.14);
            border-radius: 12px; box-shadow: 0 8px 28px rgba(30,41,59,.18);
        }
        .website-mobile-bottom-nav__group.is-open .website-mobile-bottom-nav__submenu { display: block; }
        .website-mobile-bottom-nav__submenu-item {
            display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 8px;
            color: #344054; text-decoration: none; font-size: 13px;
        }
        .website-mobile-bottom-nav__submenu-item.is-active { color: #2769a8; background: rgba(39,105,168,.09); }
        .website-mobile-bottom-nav__submenu-item i { font-size: 18px; }
    }
</style>

<script>
    (() => {
        const nav = document.querySelector('.website-mobile-bottom-nav');
        if (!nav) return;

        const links = [...nav.querySelectorAll('a[href^="#"]')];
        const setActive = (activeLink) => {
            links.forEach((link) => {
                const active = link === activeLink;
                link.classList.toggle('is-active', active);
                if (active) link.setAttribute('aria-current', 'location');
                else link.removeAttribute('aria-current');
            });
        };

        const sections = links.map((link) => {
            const id = decodeURIComponent(link.getAttribute('href').slice(1));
            return { link, section: document.getElementById(id) };
        }).filter((entry) => entry.section);

        let scheduled = false;
        const updateActiveSection = () => {
            scheduled = false;
            if (!sections.length) return;

            // Select the last section that has reached the upper part of the viewport.
            const marker = Math.min(window.innerHeight * 0.35, 220);
            let current = sections[0];
            for (const entry of sections) {
                if (entry.section.getBoundingClientRect().top <= marker) current = entry;
            }

            // Keep the final anchor active when the page reaches its bottom.
            if (window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 2) {
                current = sections[sections.length - 1];
            }
            setActive(current.link);
        };

        const scheduleUpdate = () => {
            if (scheduled) return;
            scheduled = true;
            requestAnimationFrame(updateActiveSection);
        };

        window.addEventListener('scroll', scheduleUpdate, { passive: true });
        window.addEventListener('resize', scheduleUpdate);
        window.addEventListener('hashchange', scheduleUpdate);
        scheduleUpdate();

        nav.querySelectorAll('.website-mobile-bottom-nav__toggle').forEach((toggle) => {
            toggle.addEventListener('click', () => {
                const group = toggle.closest('.website-mobile-bottom-nav__group');
                const willOpen = !group.classList.contains('is-open');
                nav.querySelectorAll('.website-mobile-bottom-nav__group.is-open').forEach((openGroup) => {
                    openGroup.classList.remove('is-open');
                    openGroup.querySelector('.website-mobile-bottom-nav__toggle')?.setAttribute('aria-expanded', 'false');
                });
                group.classList.toggle('is-open', willOpen);
                toggle.setAttribute('aria-expanded', String(willOpen));
            });
        });
        document.addEventListener('click', (event) => {
            if (event.target.closest('.website-mobile-bottom-nav__group')) return;
            nav.querySelectorAll('.website-mobile-bottom-nav__group.is-open').forEach((group) => {
                group.classList.remove('is-open');
                group.querySelector('.website-mobile-bottom-nav__toggle')?.setAttribute('aria-expanded', 'false');
            });
        });
    })();
</script>
