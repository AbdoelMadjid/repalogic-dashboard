@auth
    @php
        $mobileNavItems = [
            [
                'title' => 'Dashboard',
                'icon' => 'ti ti-building-warehouse',
                'url' => route('dashboard'),
                'active' => request()->routeIs('dashboard'),
            ],
        ];

        $buildMobileMenuItem = function (array $item) use (&$buildMobileMenuItem) {
                $url = 'javascript:void(0);';
                if (!empty($item['route']) && Route::has($item['route'])) {
                    $url = route($item['route']);
                } elseif (!empty($item['url']) && !in_array($item['url'], ['#', 'javascript:void(0);'], true)) {
                    $url = str_starts_with($item['url'], 'http') || str_starts_with($item['url'], '/')
                        ? $item['url']
                        : asset($item['url']);
                }

                $active = (!empty($item['route']) && Route::has($item['route']) &&
                    (request()->routeIs($item['route']) || request()->routeIs($item['route'] . '.*')))
                    || (!empty($item['url']) && trim(request()->path(), '/') === trim($item['url'], '/'));

                $mobileItem = [
                    'title' => $item['title'],
                    'icon' => $item['icon'] ?? 'ti ti-circle',
                    'url' => $url,
                    'active' => $active,
                ];
                foreach ($item['children'] ?? [] as $child) {
                    if (is_array($child)) {
                        $builtChild = $buildMobileMenuItem($child);
                        if ($builtChild !== null && ($builtChild['url'] !== 'javascript:void(0);' || !empty($builtChild['children']))) {
                            $mobileItem['children'][] = $builtChild;
                        }
                    }
                }
                if ($url === 'javascript:void(0);' && empty($mobileItem['children'])) {
                    return null;
                }
                return $mobileItem;
        };

        foreach ($dbMenuGroups ?? [] as $group) {
            foreach ($group['items'] ?? [] as $item) {
                if (is_array($item)) {
                    $builtItem = $buildMobileMenuItem($item);
                    if ($builtItem !== null) {
                        $mobileNavItems[] = $builtItem;
                    }
                }
            }
        }

        $mobileNavItems = array_values(collect($mobileNavItems)->all());

        foreach ($mobileNavItems as &$mobileItem) {
            if (empty($mobileItem['children'])) {
                continue;
            }
            $mobileItem['active'] = $mobileItem['active'] || collect($mobileItem['children'])
                ->contains(fn ($child) => $child['active'] || (!empty($child['children']) && collect($child['children'])->contains(fn ($grandchild) => $grandchild['active'])));
        }
        unset($mobileItem);

        // Show up to five destinations, keeping the current page visible.
        $activeIndex = collect($mobileNavItems)->search(fn ($item) => $item['active']);
        if ($activeIndex !== false && $activeIndex > 4) {
            $mobileNavItems = array_merge(array_slice($mobileNavItems, 0, 4), [$mobileNavItems[$activeIndex]]);
        } else {
            $mobileNavItems = array_slice($mobileNavItems, 0, 5);
        }
    @endphp

    <nav class="mobile-bottom-nav" aria-label="Navigasi utama">
        @foreach ($mobileNavItems as $item)
            @if (!empty($item['children']))
                <div class="mobile-bottom-nav__group{{ $item['active'] ? ' is-active' : '' }}">
                    <button type="button" class="mobile-bottom-nav__item mobile-bottom-nav__toggle{{ $item['active'] ? ' is-active' : '' }}"
                        aria-expanded="false" aria-haspopup="true">
                        <i class="{{ $item['icon'] }}" aria-hidden="true"></i>
                        <span>{{ $item['title'] }}</span>
                    </button>
                    <div class="mobile-bottom-nav__submenu">
                        @foreach ($item['children'] as $child)
                            @if ($child['url'] !== 'javascript:void(0);')
                                <a href="{{ $child['url'] }}" class="mobile-bottom-nav__submenu-item{{ $child['active'] ? ' is-active' : '' }}">
                                    <i class="{{ $child['icon'] }}" aria-hidden="true"></i><span>{{ $child['title'] }}</span>
                                </a>
                            @endif
                        @endforeach
                    </div>
                </div>
            @else
                <a href="{{ $item['url'] }}" class="mobile-bottom-nav__item{{ $item['active'] ? ' is-active' : '' }}"
                    @if ($item['active']) aria-current="page" @endif>
                    <i class="{{ $item['icon'] }}" aria-hidden="true"></i>
                    <span>{{ $item['title'] }}</span>
                </a>
            @endif
        @endforeach
    </nav>

    <style>
        .mobile-bottom-nav { display: none; }

        @media (max-width: 767.98px) {
            body { padding-bottom: calc(68px + env(safe-area-inset-bottom)); }
            .mobile-bottom-nav {
                position: fixed;
                inset: auto 0 0;
                z-index: 1050;
                display: grid;
                grid-auto-columns: 1fr;
                grid-auto-flow: column;
                min-height: 62px;
                padding: 6px 8px calc(6px + env(safe-area-inset-bottom));
                background: var(--bs-body-bg, #fff);
                border-top: 1px solid rgba(120, 130, 140, .18);
                box-shadow: 0 -4px 18px rgba(30, 41, 59, .08);
            }
            .mobile-bottom-nav__item {
                display: flex;
                min-width: 0;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 0;
                color: var(--bs-secondary-color, #76808f);
                text-decoration: none;
                text-align: center;
            }
            .mobile-bottom-nav__item i { font-size: 24px; line-height: 1; }
            .mobile-bottom-nav__item span { display: none; }
            .mobile-bottom-nav__item.is-active { color: var(--bs-primary, #6658dd); font-weight: 600; }
            .mobile-bottom-nav__item.is-active i { transform: translateY(-1px); }
            .mobile-bottom-nav__group { position: relative; display: flex; justify-content: center; }
            .mobile-bottom-nav__toggle { width: 100%; border: 0; background: transparent; font: inherit; cursor: pointer; }
            .mobile-bottom-nav__submenu {
                position: absolute; right: 0; bottom: calc(100% + 8px); display: none;
                min-width: 190px; max-width: min(270px, 80vw); max-height: 55vh; overflow-y: auto;
                padding: 6px; background: var(--bs-body-bg, #fff); border: 1px solid rgba(120,130,140,.2);
                border-radius: 12px; box-shadow: 0 8px 28px rgba(30,41,59,.18);
            }
            .mobile-bottom-nav__group.is-open .mobile-bottom-nav__submenu { display: block; }
            .mobile-bottom-nav__submenu-item {
                display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 8px;
                color: var(--bs-body-color, #344054); text-decoration: none; font-size: 13px;
            }
            .mobile-bottom-nav__submenu-item.is-active { color: var(--bs-primary, #6658dd); background: rgba(102,88,221,.09); }
            .mobile-bottom-nav__submenu-item i { font-size: 18px; }
            .mobile-bottom-nav__submenu-item span { display: inline; }
        }
    </style>
    <script>
        document.querySelectorAll('.mobile-bottom-nav__toggle').forEach((toggle) => {
            toggle.addEventListener('click', () => {
                const group = toggle.closest('.mobile-bottom-nav__group');
                const willOpen = !group.classList.contains('is-open');
                document.querySelectorAll('.mobile-bottom-nav__group.is-open').forEach((openGroup) => {
                    openGroup.classList.remove('is-open');
                    openGroup.querySelector('.mobile-bottom-nav__toggle')?.setAttribute('aria-expanded', 'false');
                });
                group.classList.toggle('is-open', willOpen);
                toggle.setAttribute('aria-expanded', String(willOpen));
            });
        });
        document.addEventListener('click', (event) => {
            if (event.target.closest('.mobile-bottom-nav__group')) return;
            document.querySelectorAll('.mobile-bottom-nav__group.is-open').forEach((group) => {
                group.classList.remove('is-open');
                group.querySelector('.mobile-bottom-nav__toggle')?.setAttribute('aria-expanded', 'false');
            });
        });
    </script>
@endauth
