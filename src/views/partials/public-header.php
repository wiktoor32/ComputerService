<?php
global $app;
?>
<header class="navbar navbar-expand-md public-navbar d-print-none">
    <div class="container-xl">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#public-menu" aria-controls="public-menu" aria-expanded="false" aria-label="Przełącz nawigację">
            <span class="navbar-toggler-icon"></span>
        </button>

        <h1 class="navbar-brand navbar-brand-autodark pe-0 pe-md-3 mb-0">
            <a href="<?= e(page_url('home')) ?>" class="text-decoration-none">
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
            </a>
        </h1>

        <div class="collapse navbar-collapse" id="public-menu">
            <ul class="navbar-nav ms-md-auto me-md-3">
                <li class="nav-item"><a class="nav-link" href="<?= e(url('#uslugi')) ?>"><span class="nav-link-title">Usługi</span></a></li>
                <li class="nav-item"><a class="nav-link" href="<?= e(url('#jak-to-dziala')) ?>"><span class="nav-link-title">Jak to działa</span></a></li>
                <li class="nav-item"><a class="nav-link" href="<?= e(url('#faq')) ?>"><span class="nav-link-title">FAQ</span></a></li>
                <li class="nav-item"><a class="nav-link" href="<?= e(page_url('status-lookup')) ?>"><span class="nav-link-title">Status naprawy</span></a></li>
            </ul>
            <a href="<?= e(page_url('report')) ?>" class="btn btn-primary">Zgłoś naprawę</a>
        </div>
    </div>
</header>
