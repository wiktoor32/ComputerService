<?php

global $app;

?>
<aside id="employee-sidebar" class="navbar navbar-vertical navbar-expand-lg navbar-dark offcanvas-lg offcanvas-start mobile-employee-sidebar" data-bs-theme="dark" tabindex="-1" aria-labelledby="employee-sidebar-title">
    <div class="container-fluid">
        <h1 class="navbar-brand navbar-brand-autodark">
            <a href="<?= e(page_url('dashboard')) ?>" class="text-decoration-none">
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
                <span class="brand-name"><?= e($app->name) ?></span>
            </a>
            <button type="button" class="btn-close btn-close-white d-lg-none ms-auto" data-bs-dismiss="offcanvas" aria-label="Zamknij nawigację"></button>
        </h1>

        <nav class="navbar-collapse" id="sidebar-menu" aria-labelledby="employee-sidebar-title">
            <span id="employee-sidebar-title" class="visually-hidden">Nawigacja pracownika</span>
            <ul class="navbar-nav pt-lg-3">
                <li class="nav-section-title">Główne</li>
                <li class="nav-item <?= is_page('dashboard') ? 'active' : '' ?>">
                    <a class="nav-link" href="<?= e(page_url('dashboard')) ?>" <?= is_page('dashboard') ? 'aria-current="page"' : '' ?>>
                        <span class="nav-link-icon"><span class="nav-glyph"><i class="ti ti-layout-dashboard"></i></span></span>
                        <span class="nav-link-title">Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">
                        <span class="nav-link-icon"><span class="nav-glyph"><i class="ti ti-ticket"></i></span></span>
                        <span class="nav-link-title">Zgłoszenia</span>
                        <span class="badge badge-sm bg-yellow-lt ms-auto">12</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">
                        <span class="nav-link-icon"><span class="nav-glyph"><i class="ti ti-user-dollar"></i></span></span>
                        <span class="nav-link-title">Klienci</span>
                    </a>
                </li>

                <li class="nav-section-title">System</li>
                <li class="nav-item">
                    <a class="nav-link" href="#">
                        <span class="nav-link-icon"><span class="nav-glyph"><i class="ti ti-assembly"></i></span></span>
                        <span class="nav-link-title">Ustawienia</span>
                    </a>
                </li>
            </ul>
        </nav>

        <div class="navbar-footer">
            <div class="nav-item">
                <a href="#" class="nav-link sidebar-employee">
                    <span class="avatar avatar-sm bg-primary-lt text-primary">ŁK</span>
                    <span class="nav-link-title">
                        <strong>Łukasz Kowalski</strong>
                        <small class="d-block text-secondary">Administrator</small>
                    </span>
                </a>
            </div>
        </div>
    </div>
</aside>
