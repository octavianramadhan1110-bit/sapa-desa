<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', ($siteSettings['village_name'] ?? 'Desa Cendana Asri') . ' · Sapa Desa')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white font-sans text-[16px] text-[var(--ink)] antialiased flex flex-col">
    @php
        $villageName = $siteSettings['village_name'] ?? 'Desa Cendana Asri';
        $villageAddress = $siteSettings['address'] ?? '';
        $emergencyPhone = $siteSettings['emergency_phone'] ?? '';
    @endphp

    <x-navbar :village-name="$villageName" />

    <main class="flex-1">
        @yield('content')
    </main>

    <x-footer
        :village-name="$villageName"
        :address="$villageAddress"
        :emergency-phone="$emergencyPhone"
    />

    <script>
        (function () {
            const mobileToggle = document.getElementById('mobile-menu-toggle');
            const mobileMenu = document.getElementById('mobile-menu');

            mobileToggle?.addEventListener('click', function () {
                const isHidden = mobileMenu.classList.toggle('hidden');
                mobileToggle.setAttribute('aria-expanded', String(!isHidden));
            });

            const dropdowns = document.querySelectorAll('[data-dropdown]');

            function closeAllDropdowns(except = null) {
                dropdowns.forEach(function (dd) {
                    if (dd === except) return;
                    const trigger = dd.querySelector('[data-dropdown-trigger]');
                    const menu = dd.querySelector('[data-dropdown-menu]');
                    const arrow = dd.querySelector('[data-dropdown-arrow]');
                    menu?.classList.add('hidden');
                    trigger?.setAttribute('aria-expanded', 'false');
                    arrow?.classList.remove('rotate-180');
                });
            }

            dropdowns.forEach(function (dd) {
                const trigger = dd.querySelector('[data-dropdown-trigger]');
                const menu = dd.querySelector('[data-dropdown-menu]');
                const arrow = dd.querySelector('[data-dropdown-arrow]');

                trigger?.addEventListener('click', function (e) {
                    e.stopPropagation();
                    const willOpen = menu.classList.contains('hidden');
                    closeAllDropdowns(dd);
                    menu.classList.toggle('hidden', !willOpen);
                    trigger.setAttribute('aria-expanded', String(willOpen));
                    arrow?.classList.toggle('rotate-180', willOpen);
                });
            });

            document.addEventListener('click', function () {
                closeAllDropdowns();
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    closeAllDropdowns();
                    if (mobileMenu && !mobileMenu.classList.contains('hidden')) {
                        mobileMenu.classList.add('hidden');
                        mobileToggle?.setAttribute('aria-expanded', 'false');
                    }
                }
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
