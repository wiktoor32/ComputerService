<?php
global $statusCode, $statusHeading, $statusMessage, $statusDetail;
?>
<section class="container-xl status-page py-5">
    <div class="status-content mx-auto<?= $statusDetail ? ' status-content-wide' : '' ?>">
        <div class="text-center">
            <p class="status-code text-primary fw-bold mb-2"><?= e((string) $statusCode) ?></p>
            <h2 class="h1 mb-3"><?= e($statusHeading) ?></h2>
            <p class="text-secondary mb-4"><?= e($statusMessage) ?></p>
            <a href="<?= e(page_url('home')) ?>" class="btn btn-primary">
                <i class="ti ti-home me-1" aria-hidden="true"></i>Wróć na stronę główną
            </a>
        </div>
        <?php if (is_array($statusDetail)): ?>
            <div class="status-error-detail text-start mt-4" role="alert">
                <h3 class="h4 mb-2">Co się stało</h3>
                <dl class="status-error-meta mb-3">
                    <div>
                        <dt>Typ</dt>
                        <dd class="font-monospace"><?= e((string) $statusDetail['type']) ?></dd>
                    </div>
                    <div>
                        <dt>Komunikat</dt>
                        <dd><?= e((string) $statusDetail['message']) ?></dd>
                    </div>
                    <div>
                        <dt>Plik</dt>
                        <dd class="font-monospace"><?= e((string) $statusDetail['file']) ?></dd>
                    </div>
                    <div>
                        <dt>Linia</dt>
                        <dd class="font-monospace"><?= e((string) $statusDetail['line']) ?></dd>
                    </div>
                </dl>
                <?php if (!empty($statusDetail['trace'])): ?>
                    <p class="text-secondary small mb-2">Ślad wywołań</p>
                    <pre class="status-error-trace mb-0"><?= e((string) $statusDetail['trace']) ?></pre>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
