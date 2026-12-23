<section class="container-xl status-page py-5">
    <div class="status-content mx-auto">
        <div class="alert alert-info d-flex align-items-start gap-2 mb-4" role="status">
            <i class="ti ti-info-circle mt-1" aria-hidden="true"></i>
            <div><strong>Widok demonstracyjny.</strong> To nie jest potwierdzenie prawdziwego zgłoszenia.</div>
        </div>

        <div class="text-center mb-4">
            <span class="avatar avatar-xl bg-green-lt text-green mb-3" aria-hidden="true">
                <i class="ti ti-circle-check fs-1"></i>
            </span>
            <h2 class="h1 mb-2">Zgłoszenie zostało przyjęte</h2>
            <p class="text-secondary mb-0">Właściwy ekran potwierdzenia będzie zawierał numer zlecenia i kod odbioru.</p>
        </div>

        <div class="card mb-4">
            <div class="card-body p-4">
                <dl class="mb-0">
                    <div class="d-flex flex-column flex-sm-row justify-content-between gap-1 py-2">
                        <dt class="text-secondary fw-normal">Przykładowy numer zlecenia</dt>
                        <dd class="mb-0 fw-semibold font-monospace"><?= e(format_order_no(1049)) ?></dd>
                    </div>
                    <div class="d-flex flex-column flex-sm-row justify-content-between gap-1 py-2">
                        <dt class="text-secondary fw-normal">Przykładowy kod odbioru</dt>
                        <dd class="mb-0 fw-semibold font-monospace"><?= e(format_pickup_code('482731')) ?></dd>
                    </div>
                </dl>
            </div>
        </div>

        <p class="text-secondary small text-center mb-4">Dane powyżej są przykładowe i nie umożliwiają sprawdzenia rzeczywistego zlecenia.</p>
        <div class="d-flex flex-wrap justify-content-center gap-2">
            <a href="<?= e(page_url('status-lookup', [ORDER_NO_QUERY_PARAM => format_order_no(1049), ORDER_PICKUP_NO_QUERY_PARAM => normalize_pickup_code('482731')])) ?>" class="btn btn-primary">Przejdź do sprawdzania statusu</a>
            <a href="<?= e(page_url('home')) ?>" class="btn btn-outline-secondary">Strona główna</a>
        </div>
    </div>
</section>
