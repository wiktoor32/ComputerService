(function () {
    'use strict';

    const menu = document.getElementById('public-menu');
    const toggle = document.querySelector('[data-bs-target="#public-menu"]');
    const header = document.querySelector('.public-navbar');
    const hero = document.querySelector('.hero');
    const heroPhoto = document.querySelector('.hero-photo');

    // strona główna - transparent header na scrollu
    if (header && hero) {
        const updateHeader = function () {
            const headerBottom = header.getBoundingClientRect().bottom;
            const aboveHeroEnd = hero.getBoundingClientRect().bottom > headerBottom + 1;
            const abovePhoto = !heroPhoto || heroPhoto.getBoundingClientRect().top > headerBottom + 16;
            header.classList.toggle('is-over-hero', aboveHeroEnd && abovePhoto);
        };

        updateHeader();
        window.addEventListener('scroll', updateHeader, { passive: true });
        window.addEventListener('resize', updateHeader);
        if (menu) {
            menu.addEventListener('shown.bs.collapse', updateHeader);
            menu.addEventListener('hidden.bs.collapse', updateHeader);
        }
    }

    // menu
    if (menu && toggle) {
        menu.addEventListener('click', function (event) {
            const link = event.target.closest('a');
            if (!link || toggle.getAttribute('aria-expanded') !== 'true') {
                return;
            }

            const url = new URL(link.href);
            if (url.origin === location.origin && url.pathname === location.pathname && url.hash &&
                !event.ctrlKey && !event.metaKey && !event.shiftKey && !event.altKey) {
                event.preventDefault();
                menu.addEventListener('hidden.bs.collapse', function () {
                    if (location.hash === url.hash) {
                        document.getElementById(decodeURIComponent(url.hash.slice(1)))?.scrollIntoView();
                    } else {
                        location.hash = url.hash;
                    }
                }, { once: true });
            }

            toggle.click();
        });
    }
})();
