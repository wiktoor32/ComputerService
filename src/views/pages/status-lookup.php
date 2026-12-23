<?php

    $orderNo = null;
    $orderPickupNo = null;

    if(isset($_GET[ORDER_NO_QUERY_PARAM]))
    {
        $orderNo = trim("".$_GET[ORDER_NO_QUERY_PARAM]);
    }
    if(isset($_GET[ORDER_PICKUP_NO_QUERY_PARAM]))
    {
        // normalizujemy do formy 123456 zamiast np. 12 34 56 lub 123 456
        $orderPickupNo = normalize_pickup_code("".$_GET[ORDER_PICKUP_NO_QUERY_PARAM]);
    }

    // przy wypełnionych z linku danych wyłączamy inputy
    $readonly = ($orderNo != "" && $orderNo != null) & ($orderPickupNo != "" && $orderPickupNo != null);

    $statusExamples = [
        [
            "order" => "ZS#1048",
            "badge" => "Przyjęte",
            "badgeClass" => "bg-blue-lt",
            "state" => "received",
            "title" => "Sprzęt przyjęty do serwisu",
            "summary" => "Oczekuje na diagnozę.",
            "device" => "Laptop",
            "issue" => "Laptop nie uruchamia się",
            "comment" => "Przykładowy wpis: sprzęt zarejestrowany w serwisie.",
        ],
        [
            "order" => "ZS#1049",
            "badge" => "Wycena",
            "badgeClass" => "bg-yellow-lt",
            "state" => "estimate",
            "title" => "Wycena do akceptacji",
            "summary" => "Przed rozpoczęciem naprawy.",
            "device" => "Komputer stacjonarny",
            "issue" => "Głośna praca wentylatora",
            "comment" => "Przykładowy wpis: wycena oczekuje na decyzję klienta.",
            "amountLabel" => "Przykładowa wycena",
            "amount" => "180,00 zł",
        ],
        [
            "order" => "ZS#1050",
            "badge" => "W realizacji",
            "badgeClass" => "bg-azure-lt",
            "state" => "in-progress",
            "title" => "Naprawa w toku",
            "summary" => "Trwają prace serwisowe.",
            "device" => "Laptop",
            "issue" => "Uszkodzone gniazdo zasilania",
            "comment" => "Przykładowy wpis: serwis realizuje zgłoszoną naprawę.",
        ],
        [
            "order" => "ZS#1051",
            "badge" => "Zakończono",
            "badgeClass" => "bg-green-lt",
            "state" => "completed",
            "title" => "Naprawa zakończona",
            "summary" => "Laptop jest gotowy do odbioru.",
            "device" => "Laptop",
            "issue" => "Laptop nie uruchamia się",
            "comment" => "Przykładowy wpis: naprawa została wykonana.",
            "amountLabel" => "Przykładowy koszt końcowy",
            "amount" => "450,00 zł",
            "invoice" => true,
        ],
    ];
?>
<section class="container-xl report-page py-4 py-lg-5">
    <header class="report-intro">
        <h2 class="h1 mb-2">Sprawdź status naprawy</h2>
        <p class="text-secondary mb-3">Wpisz numer zlecenia i kod odbioru otrzymane po przyjęciu sprzętu.</p>
        <a href="<?= e(page_url('report')) ?>" class="link-secondary">Nie masz jeszcze zgłoszenia? Zgłoś naprawę</a>
    </header>

    <div class="alert alert-info d-flex align-items-start gap-2" role="status">
        <i class="ti ti-info-circle mt-1" aria-hidden="true"></i>
        <div><strong>Podgląd demonstracyjny.</strong> Wyszukiwanie statusu nie jest jeszcze dostępne.</div>
    </div>

    <form class="card" method="get" action="<?= e(page_url('status-lookup')) ?>">
        <div class="card-body p-4 p-md-5">
            <h3 class="h3 mb-3">Dane zlecenia</h3>
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="order-number" class="form-label">Numer zlecenia</label>
                    <input id="order-number" name="order_number" type="text" class="form-control" placeholder="ZS#1048" value="<?= e($orderNo ?? '') ?>" autocomplete="off" disabled>
                </div>
                <div class="col-md-6">
                    <label for="pickup-code" class="form-label">Kod odbioru</label>
                    <input id="pickup-code" name="pickup_code" type="text" class="form-control" placeholder="Kod z potwierdzenia" value="<?= e($orderPickupNo ?? '') ?>" autocomplete="off" disabled>
                </div>
            </div>
        </div>
        <?=honeypot_field()?>
        <?=csrf_field()?>
        <div class="card-footer d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 p-4">
            <span class="text-secondary small">Brak połączenia z wyszukiwaniem zleceń.</span>
            <button type="submit" class="btn btn-primary" disabled>
                <i class="ti ti-search me-1" aria-hidden="true"></i>Sprawdź status
            </button>
        </div>
    </form>

    <section class="status-examples-section mt-4" aria-labelledby="status-examples-title">
        <header class="status-examples-heading">
            <h3 id="status-examples-title" class="h2 mb-1">Przykładowe statusy</h3>
            <p class="text-secondary mb-0">Demonstracyjne etapy zlecenia. Wyszukiwanie statusu nie jest jeszcze dostępne.</p>
        </header>
        <div class="status-examples-grid">
            <?php foreach ($statusExamples as $example): ?>
                <article class="card status-result-card status-example--<?= e($example['state']) ?>" aria-label="Przykładowy status zlecenia <?= e($example['order']) ?>">
                    <div class="card-header status-result-header">
                        <div class="status-result-heading">
                            <h4 class="card-title mb-1">Zlecenie <span class="font-monospace"><?= e($example['order']) ?></span></h4>
                            <p class="text-secondary small mb-0">Przykładowy wynik</p>
                        </div>
                        <span class="badge <?= e($example['badgeClass']) ?> status-result-badge"><?= e($example['badge']) ?></span>
                    </div>
                    <div class="card-body status-result-body">
                        <div class="status-result-summary">
                            <span class="status-result-icon" aria-hidden="true"><i class="ti ti-<?= $example['state'] === 'completed' ? 'circle-check' : 'tool' ?>"></i></span>
                            <div>
                                <h5 class="h4 mb-1"><?= e($example['title']) ?></h5>
                                <p class="text-secondary mb-0"><?= e($example['summary']) ?></p>
                            </div>
                        </div>

                        <dl class="status-result-details mb-0">
                            <div class="status-result-detail">
                                <dt>Urządzenie</dt>
                                <dd><?= e($example['device']) ?></dd>
                            </div>
                            <div class="status-result-detail">
                                <dt>Zgłoszony problem</dt>
                                <dd><?= e($example['issue']) ?></dd>
                            </div>
                            <div class="status-result-detail status-result-detail-comment">
                                <dt>Komentarz serwisu</dt>
                                <dd><?= e($example['comment']) ?></dd>
                            </div>
                        </dl>

                        <?php if (isset($example['amount'])): ?>
                            <div class="status-result-total">
                                <div>
                                    <span class="text-secondary small"><?= e($example['amountLabel']) ?></span>
                                    <strong class="status-result-price"><?= e($example['amount']) ?></strong>
                                </div>
                                <?php if (!empty($example['invoice'])): ?>
                                    <button type="button" class="btn btn-outline-primary" disabled aria-describedby="invoice-unavailable-<?= e($example['order']) ?>">
                                        <i class="ti ti-file-download me-1" aria-hidden="true"></i>Pobierz fakturę
                                    </button>
                                <?php endif; ?>
                            </div>
                            <?php if (!empty($example['invoice'])): ?>
                                <p id="invoice-unavailable-<?= e($example['order']) ?>" class="text-secondary small mb-0">Pobieranie faktur nie jest jeszcze dostępne.</p>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
</section>
