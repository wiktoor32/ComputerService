<?php

declare(strict_types=1);

global $app;
?>
<footer class="footer footer-transparent d-print-none app-footer">
    <div class="container-xl">
        <div class="row g-4 align-items-center">
            <div class="col-lg-4">
                <div class="d-flex align-items-center gap-3">
                    <span class="brand-mark">
                        <svg
                                width="38"
                                height="38"
                                viewBox="0 0 48 48"
                                fill="none"
                                xmlns="http://www.w3.org/2000/svg"
                                aria-label="Computer Service"
                                role="img"
                        >
                            <rect
                                    x="7" y="9"
                                    width="34" height="24"
                                    rx="4"
                                    stroke="currentColor"
                                    stroke-width="2.5"
                            />

                            <path
                                    d="M17 40H31M24 33V40"
                                    stroke="currentColor"
                                    stroke-width="2.5"
                                    stroke-linecap="round"
                            />

                            <path
                                    d="M27 13L18 25H25L21 34L33 19H25L27 13Z"
                                    fill="#60A5FA"
                            />
                        </svg>
                    </span>
                    <div>
                        <div class="fw-semibold"><?= e($app->name) ?></div>
                        <div class="text-secondary small">Panel zarządzania serwisem</div>
                    </div>
                </div>
                <div class="text-secondary small mt-3">
                    © <?= date('Y') ?> <?= e($app->name) ?> · v<?= e($app->version) ?>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="footer-authors">
                    <div class="text-secondary text-uppercase small fw-semibold footer-label">Autorzy</div>
                    <div class="d-flex flex-wrap gap-2 mt-2">
                        <div class="author-chip">
                            <span class="avatar avatar-xs bg-primary-lt text-primary">ŁP</span>
                            <span>Łukasz Piwowar</span>
                        </div>
                        <div class="author-chip">
                            <span class="avatar avatar-xs bg-azure-lt text-azure">WK</span>
                            <span>Wiktor Kościelak</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 text-lg-end">
                <div class="footer-stack">
                    <div class="d-flex justify-content-lg-end gap-3">
                        <span class="text-secondary small">Tabler · PHP</span>
                    </div>
                    <div class="text-secondary small mt-2">Projekt - Programowanie w PHP</div>
                </div>
            </div>
        </div>
    </div>
</footer>
