<!doctype html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="@yield('robots', 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1')">
    <meta name="author" content="{{ $setting_web?->name ?? 'Majelis Ulama Indonesia Kota Bukittinggi' }}">
    <meta name="theme-color" content="#017F5F">
    <meta property="og:site_name" content="{{ $setting_web?->name ?? 'MUI Kota Bukittinggi' }}">
    <meta property="og:locale" content="id_ID">
    <meta name="twitter:card" content="summary_large_image">
    @yield('seo')
    @php
        $appFavicon = isset($setting_web) && $setting_web?->favicon
            ? $setting_web->getFavicon()
            : asset('favicon.ico');
        $appLogo = isset($setting_web) && $setting_web?->logo
            ? $setting_web->getLogo()
            : $appFavicon;
        $orgSameAs = array_values(array_filter([
            $setting_web?->facebook ?? null,
            $setting_web?->instagram ?? null,
            $setting_web?->twitter ?? null,
            $setting_web?->youtube ?? null,
        ], fn ($url) => is_string($url) && str_starts_with($url, 'http')));
    @endphp
    <link rel="icon" href="{{ $appFavicon }}" type="image/png">
    <link rel="shortcut icon" href="{{ $appFavicon }}">
    <link rel="apple-touch-icon" href="{{ $appFavicon }}">
    <link rel="sitemap" type="application/xml" title="Sitemap" href="{{ route('seo.sitemap') }}">
    <link rel="alternate" type="application/rss+xml" title="RSS Berita {{ $setting_web?->name ?? 'MUI Kota Bukittinggi' }}" href="{{ route('seo.rss') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,500;0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        paper: '#F7FAF8',
                        sand: '#EDF3F0',
                        ink: '#0F1A14',
                        muted: '#47554E',
                        line: '#D5DFD9',
                        emeraldMui: {
                            DEFAULT: '#017F5F',
                            dark: '#015C45',
                            wash: '#E6F4F0',
                        },
                        brass: {
                            DEFAULT: '#0F766E',
                            warm: '#FDE68A',
                            soft: '#E6F4F0',
                        },
                    },
                    fontFamily: {
                        serif: ['"Lora"', 'Georgia', 'serif'],
                        sans: ['"Plus Jakarta Sans"', 'system-ui', '-apple-system', 'sans-serif'],
                    },
                },
            },
        };
    </script>

    <style type="text/tailwindcss">
        @layer base {
            html {
                font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
                color: #0F1A14;
                background-color: #F7FAF8;
                -webkit-font-smoothing: antialiased;
            }

            body {
                overflow-x: hidden;
            }

            a[href], button, summary, select, label[for],
            label:has(> input[type="checkbox"], > input[type="radio"]),
            [role="button"], [role="link"], [role="tab"], [role="menuitem"], [role="option"], [role="switch"],
            input[type="checkbox"], input[type="radio"], input[type="file"],
            input[type="submit"], input[type="button"], input[type="reset"], input[type="range"], input[type="color"] {
                cursor: pointer;
            }

            :disabled, [aria-disabled="true"] {
                cursor: not-allowed;
            }

            :is(a, button, input[type="checkbox"], input[type="radio"], input[type="file"], input[type="submit"], input[type="button"], input[type="reset"], summary, [tabindex]):focus-visible {
                outline: 2px solid #017F5F;
                outline-offset: 2px;
            }

            @media (prefers-reduced-motion: reduce) {
                *, *::before, *::after {
                    animation-duration: 0.01ms !important;
                    animation-iteration-count: 1 !important;
                    transition-duration: 0.01ms !important;
                    scroll-behavior: auto !important;
                }
            }
        }

        .skip-link {
            position: absolute;
            top: -100px;
            left: 1rem;
            z-index: 100;
            background: #017F5F;
            color: #FFFFFF;
            padding: 0.75rem 1.25rem;
            border-radius: 0.5rem;
            font-weight: 600;
            font-size: 0.875rem;
        }
        .skip-link:focus {
            top: 1rem;
        }

        @layer components {
            .mui-label {
                @apply block text-[13px] font-semibold text-ink mb-1.5 tracking-[0.01em];
            }
            .mui-input,
            .mui-textarea,
            .mui-select {
                width: 100%;
                background-color: #FFFFFF;
                color: #0F1A14;
                border: 1px solid #85948C;
                border-radius: 0.625rem;
                font-size: 0.875rem;
                line-height: 1.45;
                box-shadow: 0 1px 2px rgba(15, 26, 20, 0.03);
                transition: border-color 150ms ease, box-shadow 150ms ease, background-color 150ms ease;
            }
            .mui-input,
            .mui-select {
                min-height: 46px;
                padding: 0.625rem 0.95rem;
            }
            .mui-textarea {
                min-height: 124px;
                padding: 0.75rem 0.95rem;
                resize: vertical;
            }
            .mui-select {
                appearance: none;
                padding-right: 2.5rem;
                background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='%2347554E'%3E%3Cpath fill-rule='evenodd' d='M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.17l3.71-3.94a.75.75 0 1 1 1.08 1.04l-4.25 4.5a.75.75 0 0 1-1.08 0l-4.25-4.5a.75.75 0 0 1 .02-1.06Z' clip-rule='evenodd'/%3E%3C/svg%3E");
                background-repeat: no-repeat;
                background-position: right 0.75rem center;
                background-size: 1.15rem 1.15rem;
            }
            .mui-input::placeholder,
            .mui-textarea::placeholder {
                color: #64748B;
            }
            .mui-input:hover,
            .mui-textarea:hover,
            .mui-select:hover {
                border-color: #47554E;
            }
            .mui-input:focus,
            .mui-input:focus-visible,
            .mui-textarea:focus,
            .mui-textarea:focus-visible,
            .mui-select:focus,
            .mui-select:focus-visible {
                outline: none;
                border-color: #017F5F;
                box-shadow: 0 0 0 3px rgba(1, 127, 95, 0.14);
            }
            .mui-input[aria-invalid="true"],
            .mui-textarea[aria-invalid="true"],
            .mui-select[aria-invalid="true"] {
                border-color: #B91C1C;
                box-shadow: 0 0 0 3px rgba(185, 28, 28, 0.10);
            }
            .mui-input-dark {
                width: 100%;
                min-height: 46px;
                padding: 0.625rem 0.95rem;
                background-color: #FFFFFF;
                color: #0F1A14;
                border: 1px solid rgba(255, 255, 255, 0.45);
                border-radius: 0.625rem;
                font-size: 0.875rem;
                transition: border-color 150ms ease, box-shadow 150ms ease;
            }
            .mui-input-dark::placeholder {
                color: #64748B;
            }
            .mui-input-dark:focus,
            .mui-input-dark:focus-visible {
                outline: none;
                border-color: #FDE68A;
                box-shadow: 0 0 0 3px rgba(253, 230, 138, 0.28);
            }
            .mui-error {
                @apply mt-1.5 text-xs font-medium text-red-700;
            }
            .mui-hint {
                @apply mt-1.5 text-xs text-muted;
            }
        }

        .prose-mui {
            color: #0F1A14;
            line-height: 1.8;
            font-size: 1.035rem;
        }
        .prose-mui h1, .prose-mui h2, .prose-mui h3, .prose-mui h4 {
            font-family: 'Lora', Georgia, serif;
            color: #0F1A14;
            font-weight: 700;
            margin-top: 1.75rem;
            margin-bottom: 0.75rem;
            line-height: 1.3;
        }
        .prose-mui h2 { font-size: 1.5rem; }
        .prose-mui h3 { font-size: 1.25rem; }
        .prose-mui p { margin-bottom: 1.15rem; }
        .prose-mui ul { list-style: disc; padding-left: 1.5rem; margin-bottom: 1.15rem; }
        .prose-mui ol { list-style: decimal; padding-left: 1.5rem; margin-bottom: 1.15rem; }
        .prose-mui li { margin-bottom: 0.4rem; }
        .prose-mui a { color: #017F5F; text-decoration: underline; text-underline-offset: 3px; }
        .prose-mui a:hover { color: #015C45; }
        .prose-mui img { max-width: 100%; height: auto; border-radius: 0.5rem; margin: 1.25rem 0; }
        .prose-mui blockquote {
            border-left: 3px solid #017F5F;
            background: #EDF3F0;
            padding: 0.85rem 1.25rem;
            margin: 1.25rem 0;
            font-style: italic;
        }
        .prose-mui table {
            width: 100%;
            border-collapse: collapse;
            margin: 1.25rem 0;
            overflow-x: auto;
            display: block;
        }
        .prose-mui th, .prose-mui td {
            border: 1px solid #D5DFD9;
            padding: 0.5rem 0.75rem;
            text-align: left;
        }
        .prose-mui th { background: #EDF3F0; font-weight: 600; }
    </style>

    @yield('styles')
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'Organization',
                    '@id' => route('home') . '#organization',
                    'name' => $setting_web?->name ?? 'Majelis Ulama Indonesia Kota Bukittinggi',
                    'url' => route('home'),
                    'logo' => [
                        '@type' => 'ImageObject',
                        'url' => $appLogo,
                    ],
                    'email' => $setting_web?->email ?: null,
                    'telephone' => $setting_web?->phone ?: null,
                    'address' => (!empty($setting_web?->address) && $setting_web->address !== '-') ? [
                        '@type' => 'PostalAddress',
                        'streetAddress' => $setting_web->address,
                        'addressLocality' => 'Bukittinggi',
                        'addressRegion' => 'Sumatera Barat',
                        'addressCountry' => 'ID',
                    ] : null,
                    'sameAs' => $orgSameAs,
                ],
                [
                    '@type' => 'WebSite',
                    '@id' => route('home') . '#website',
                    'url' => route('home'),
                    'name' => $setting_web?->name ?? 'Majelis Ulama Indonesia Kota Bukittinggi',
                    'inLanguage' => 'id-ID',
                    'publisher' => [
                        '@id' => route('home') . '#organization',
                    ],
                    'potentialAction' => [
                        '@type' => 'SearchAction',
                        'target' => route('news') . '?q={search_term_string}',
                        'query-input' => 'required name=search_term_string',
                    ],
                ],
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
    @stack('schema')
</head>

<body class="min-h-screen flex flex-col bg-paper text-ink selection:bg-emeraldMui selection:text-white">
    <a href="#main-content" class="skip-link">Langsung ke konten utama</a>

    @include('front.partials.header')

    <div id="main-content" tabindex="-1" class="flex-1 focus:outline-none">
        @yield('content')
    </div>

    @include('front.partials.footer')

    @sweetAlert

    <script>
        (function () {
            const toggleBtn = document.getElementById('mobile-menu-toggle');
            const closeBtn = document.getElementById('mobile-menu-close');
            const drawer = document.getElementById('mobile-menu-drawer');
            const backdrop = document.getElementById('mobile-menu-backdrop');

            function setMobileMenu(open) {
                if (!drawer || !toggleBtn) return;
                drawer.classList.toggle('hidden', !open);
                toggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
                document.body.classList.toggle('overflow-hidden', open);
                if (open && closeBtn) {
                    closeBtn.focus();
                } else if (!open) {
                    toggleBtn.focus();
                }
            }

            if (toggleBtn && drawer) {
                toggleBtn.addEventListener('click', function () {
                    const isOpen = toggleBtn.getAttribute('aria-expanded') === 'true';
                    setMobileMenu(!isOpen);
                });
            }
            if (closeBtn) {
                closeBtn.addEventListener('click', function () { setMobileMenu(false); });
            }
            if (backdrop) {
                backdrop.addEventListener('click', function () { setMobileMenu(false); });
            }

            const dropdownTriggers = document.querySelectorAll('[data-nav-dropdown-trigger]');
            function closeAllDropdowns(exceptId) {
                dropdownTriggers.forEach(function (btn) {
                    const targetId = btn.getAttribute('aria-controls');
                    const menu = targetId ? document.getElementById(targetId) : null;
                    if (!menu || targetId === exceptId) return;
                    menu.classList.add('hidden');
                    btn.setAttribute('aria-expanded', 'false');
                });
            }

            dropdownTriggers.forEach(function (btn) {
                const targetId = btn.getAttribute('aria-controls');
                const menu = targetId ? document.getElementById(targetId) : null;
                if (!menu) return;

                btn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    const isOpen = btn.getAttribute('aria-expanded') === 'true';
                    closeAllDropdowns(isOpen ? null : targetId);
                    menu.classList.toggle('hidden', isOpen);
                    btn.setAttribute('aria-expanded', isOpen ? 'false' : 'true');
                });
            });

            document.addEventListener('click', function (e) {
                if (!e.target.closest('[data-nav-dropdown]')) {
                    closeAllDropdowns(null);
                }
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    closeAllDropdowns(null);
                    if (drawer && !drawer.classList.contains('hidden')) {
                        setMobileMenu(false);
                    }
                }
            });
        })();
    </script>

    @yield('scripts')
</body>

</html>
