<?php

$services = [
    [
        'title' => 'Naprawa laptopów i komputerów',
        'text' => 'Diagnoza usterek, wymiana podzespołów, czyszczenie i konserwacja sprzętu.',
        'tone' => 'primary',
        'icon' => '<path d="M3 19l18 0"/><path d="M5 6a1 1 0 0 1 1 -1h12a1 1 0 0 1 1 1v8a1 1 0 0 1 -1 1h-12a1 1 0 0 1 -1 -1l0 -8"/>',
    ],
    [
        'title' => 'Odzyskiwanie danych',
        'text' => 'Ratujemy zdjęcia, dokumenty i projekty z uszkodzonych dysków oraz nośników.',
        'tone' => 'azure',
        'icon' => '<path d="M12 6m-8 0a8 3 0 1 0 16 0a8 3 0 1 0 -16 0"/><path d="M4 6v6a8 3 0 0 0 16 0v-6"/><path d="M4 12v6a8 3 0 0 0 16 0v-6"/>',
    ],
    [
        'title' => 'Usuwanie wirusów i bezpieczeństwo',
        'text' => 'Czyszczenie z malware, instalacja zabezpieczeń i konfiguracja kopii zapasowych.',
        'tone' => 'green',
        'icon' => '<path d="M12 3a12 12 0 0 0 8.5 3a12 12 0 0 1 -8.5 15a12 12 0 0 1 -8.5 -15a12 12 0 0 0 8.5 -3"/>',
    ],
    [
        'title' => 'Sieci i Wi-Fi',
        'text' => 'Konfiguracja routerów, poprawa zasięgu i stabilności domowych oraz firmowych sieci.',
        'tone' => 'orange',
        'icon' => '<path d="M12 18l.01 0"/><path d="M9.172 15.172a4 4 0 0 1 5.656 0"/><path d="M6.343 12.343a8 8 0 0 1 11.314 0"/><path d="M3.515 9.515c4.686 -4.687 12.284 -4.687 17 0"/>',
    ],
    [
        'title' => 'Zestawy i stanowiska',
        'text' => 'Dobór, montaż i konfiguracja komputerów stacjonarnych dopasowanych do Twoich potrzeb.',
        'tone' => 'purple',
        'icon' => '<path d="M3 5a1 1 0 0 1 1 -1h16a1 1 0 0 1 1 1v10a1 1 0 0 1 -1 1h-16a1 1 0 0 1 -1 -1v-10"/><path d="M7 20h10"/><path d="M9 16l-1 4"/><path d="M15 16l1 4"/>',
    ],
    [
        'title' => 'Obsługa firm',
        'text' => 'Stała opieka IT, przeglądy stanowisk i szybkie reagowanie na awarie w Twojej firmie.',
        'tone' => 'red',
        'icon' => '<path d="M3 7m0 2a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v9a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2z"/><path d="M8 7v-2a2 2 0 0 1 2 -2h4a2 2 0 0 1 2 2v2"/>',
    ],
];

$steps = [
    ['Zgłoś problem', 'Opisz usterkę w krótkim formularzu online. Zajmie to mniej niż 2 minuty.'],
    ['Przekaż sprzęt', 'Dostarcz urządzenie do serwisu lub umów odbiór. My zajmiemy się resztą.'],
    ['Odbierz naprawiony sprzęt', 'Informujemy o wycenie i postępach, a po naprawie dajemy znać, że wszystko gotowe.'],
];

$faq = [
    ['Ile trwa naprawa?', 'Proste usterki zwykle naprawiamy w 1-2 dni robocze. Przy bardziej złożonych problemach informujemy o terminie po diagnozie.'],
    ['Czy diagnoza jest płatna?', 'Wstępna diagnoza jest bezpłatna. Koszt naprawy poznasz przed rozpoczęciem prac i to Ty decydujesz, czy chcesz je wykonać.'],
    ['Czy moje dane są bezpieczne?', 'Tak. Dane klientów traktujemy poufnie i bez zgody nie przeglądamy zawartości dysków.'],
];
?>
<section class="hero">
    <div class="hero-bg" aria-hidden="true">
        <span class="hero-grid"></span>
    </div>
    <div class="container-xl">
        <div class="row align-items-center g-4">
            <div class="col-lg-6 hero-copy">
                <span class="badge bg-primary-lt mb-3"><i class="ti ti-device-desktop-check me-1" aria-hidden="true"></i> Serwis komputerów i laptopów</span>
                <h2 class="hero-title">Szybka i uczciwa naprawa Twojego sprzętu</h2>
                <p class="hero-lead text-secondary">
                    Zgłoś usterkę online, a my zajmiemy się resztą. Bezpłatna diagnoza,
                    jasna wycena przed naprawą i bieżące informacje o postępach.
                </p>
                <div class="d-flex flex-wrap gap-2 mt-4">
                    <a href="<?= e(page_url('report')) ?>" class="btn btn-primary btn-lg">Zgłoś naprawę</a>
                    <a href="<?= e(url('#uslugi')) ?>" class="btn btn-outline-secondary btn-lg">Zobacz usługi</a>
                </div>
                <div class="d-flex flex-wrap gap-4 mt-5 text-secondary small">
                    <span><strong class="text-body">Bezpłatna</strong> diagnoza</span>
                    <span><strong class="text-body">Wycena</strong> przed naprawą</span>
                    <span><strong class="text-body">Poufność</strong> danych</span>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-visual">
                    <img
                        src="<?= e(url('dist/img/technician-repair.webp')) ?>"
                        alt="Technik serwisowy precyzyjnie naprawia laptop na stanowisku serwisowym"
                        class="hero-photo"
                        fetchpriority="high"
                    >
                    <div class="hero-photo-caption">
                        <span class="hero-caption-icon"><i class="ti ti-shield-check" aria-hidden="true"></i></span>
                        <span>
                            <strong>Pełna kontrola nad naprawą</strong>
                            <small>Wycena przed rozpoczęciem prac</small>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="home-section" id="uslugi">
    <div class="container-xl">
        <div class="section-heading">
            <h3>Czym się zajmujemy</h3>
            <p class="text-secondary">Kompleksowa obsługa komputerów dla osób prywatnych i firm.</p>
        </div>
        <div class="row row-cards">
            <?php foreach ($services as $service): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card card-link-pop h-100">
                        <div class="card-body">
                            <span class="avatar avatar-lg bg-<?= e($service['tone']) ?>-lt text-<?= e($service['tone']) ?> mb-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?= $service['icon'] ?></svg>
                            </span>
                            <h4 class="mb-2"><?= e($service['title']) ?></h4>
                            <p class="text-secondary mb-0"><?= e($service['text']) ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="home-section bg-surface-secondary" id="jak-to-dziala">
    <div class="container-xl">
        <div class="section-heading">
            <h3>Jak to działa</h3>
            <p class="text-secondary">Trzy proste kroki od zgłoszenia do odbioru sprzętu.</p>
        </div>
        <div class="row row-cards">
            <?php foreach ($steps as $index => [$title, $text]): ?>
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <span class="avatar bg-primary text-white mb-3"><?= $index + 1 ?></span>
                            <h4 class="mb-2"><?= e($title) ?></h4>
                            <p class="text-secondary mb-0"><?= e($text) ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="home-section" id="faq">
    <div class="container-xl">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="section-heading mb-0">
                    <h3>Najczęstsze pytania</h3>
                    <p class="text-secondary">Nie znalazłeś odpowiedzi? Zgłoś sprzęt, a skontaktujemy się z Tobą.</p>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="accordion" id="faq-accordion">
                    <?php foreach ($faq as $index => [$question, $answer]): ?>
                        <div class="accordion-item">
                            <h4 class="accordion-header">
                                <button class="accordion-button <?= $index === 0 ? '' : 'collapsed' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#faq-<?= $index ?>" aria-expanded="<?= $index === 0 ? 'true' : 'false' ?>">
                                    <?= e($question) ?>
                                </button>
                            </h4>
                            <div id="faq-<?= $index ?>" class="accordion-collapse collapse <?= $index === 0 ? 'show' : '' ?>" data-bs-parent="#faq-accordion">
                                <div class="accordion-body text-secondary"><?= e($answer) ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="home-section pt-0">
    <div class="container-xl">
        <div class="card cta-card">
            <div class="card-body p-5">
                <div class="row align-items-center g-3">
                    <div class="col-lg">
                        <h3 class="mb-1">Coś nie działa tak jak powinno?</h3>
                        <p class="mb-0 opacity-75">Opisz problem, a zajmiemy się diagnozą.</p>
                    </div>
                    <div class="col-lg-auto">
                        <a href="<?= e(page_url('report')) ?>" class="btn btn-light btn-lg">Zgłoś naprawę</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
