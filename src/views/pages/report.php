<section class="container-xl report-page py-4 py-lg-5">
    <header class="report-intro">
        <h2 class="h1 mb-2">Zgłoś sprzęt do serwisu</h2>
        <p class="text-secondary mb-3">Opisz urządzenie i problem. Te informacje pomogą przygotować obsługę zgłoszenia.</p>
        <div class="d-flex flex-wrap gap-3">
            <a href="<?= e(page_url('home')) ?>" class="link-secondary"><i class="ti ti-arrow-left me-1" aria-hidden="true"></i>Strona główna</a>
            <a href="<?= e(page_url('status-lookup')) ?>">Masz już numer zlecenia? Sprawdź status.</a>
        </div>
    </header>

    <div class="alert alert-info d-flex align-items-start gap-2" role="status">
        <i class="ti ti-info-circle mt-1" aria-hidden="true"></i>
        <div><strong>Formularz demonstracyjny.</strong> Zgłoszenie nie zostanie wysłane ani zapisane.</div>
    </div>

    <form class="card" aria-describedby="report-form-note">
        <div class="card-body p-4 p-md-5">
            <p id="report-form-note" class="text-secondary small mb-4">
                Pola oznaczone „wymagane” są potrzebne do przygotowania zgłoszenia.
            </p>

            <fieldset class="mb-4">
                <legend class="h3 mb-3">Dane kontaktowe</legend>
                <div class="row g-3">
                    <div class="col-12">
                        <label for="customer-name" class="form-label">Imię i nazwisko <span class="text-secondary small">(wymagane)</span></label>
                        <input id="customer-name" name="customer_name" type="text" class="form-control" autocomplete="name" required>
                    </div>
                    <div class="col-md-6">
                        <label for="customer-email" class="form-label">Adres e-mail <span class="text-secondary small">(wymagane)</span></label>
                        <input id="customer-email" name="customer_email" type="email" class="form-control" autocomplete="email" required>
                    </div>
                    <div class="col-md-6">
                        <label for="customer-phone" class="form-label">Telefon <span class="text-secondary small">(opcjonalnie)</span></label>
                        <input id="customer-phone" name="customer_phone" type="tel" class="form-control" autocomplete="tel">
                    </div>
                </div>
            </fieldset>

            <fieldset class="mb-4">
                <legend class="h3 mb-3">Informacje o urządzeniu</legend>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="device-type" class="form-label">Rodzaj urządzenia <span class="text-secondary small">(wymagane)</span></label>
                        <select id="device-type" name="device_type" class="form-select" required>
                            <option value="" selected disabled>Wybierz urządzenie</option>
                            <option value="laptop">Laptop</option>
                            <option value="desktop">Komputer stacjonarny</option>
                            <option value="other">Inne urządzenie</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="device-brand" class="form-label">Marka i model <span class="text-secondary small">(opcjonalnie)</span></label>
                        <input id="device-brand" name="device_brand_model" type="text" class="form-control" autocomplete="off">
                    </div>
                </div>
            </fieldset>

            <fieldset>
                <legend class="h3 mb-3">Opis zgłoszenia</legend>
                <div class="mb-3">
                    <label for="fault-description" class="form-label">Co się dzieje z urządzeniem? <span class="text-secondary small">(wymagane)</span></label>
                    <textarea id="fault-description" name="fault_description" class="form-control" rows="4" required></textarea>
                </div>
                <div>
                    <label for="repair-scope" class="form-label">Oczekiwany zakres naprawy <span class="text-secondary small">(opcjonalnie)</span></label>
                    <textarea id="repair-scope" name="repair_scope" class="form-control" rows="3"></textarea>
                    <div class="form-hint">Napisz, na czym najbardziej Ci zależy.</div>
                </div>
            </fieldset>
        </div>

        <?=honeypot_field()?>
        <?=csrf_field()?>

        <div class="card-footer d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 p-4">
            <span class="text-secondary small">Wysyłanie zgłoszeń nie jest jeszcze dostępne.</span>
            <button type="button" class="btn btn-primary" disabled>
                <i class="ti ti-send me-1" aria-hidden="true"></i>Wyślij zgłoszenie
            </button>
        </div>
    </form>
    <p class="mt-3 mb-0 text-secondary small">
        <a href="<?= e(page_url('report-success')) ?>">Zobacz przykładowy ekran potwierdzenia zgłoszenia</a>
    </p>
</section>
