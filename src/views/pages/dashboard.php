<?php

$stats = [
    ['label' => 'Otwarte zgłoszenia', 'value' => '24', 'change' => '+8.2%', 'tone' => 'primary', 'icon' => 'T'],
    ['label' => 'W realizacji', 'value' => '12', 'change' => '+3.1%', 'tone' => 'azure', 'icon' => '→'],
    ['label' => 'Zakończone w tym miesiącu', 'value' => '86', 'change' => '+12.4%', 'tone' => 'green', 'icon' => '✓'],
    ['label' => 'Przychód netto', 'value' => '18 420 zł', 'change' => '+6.8%', 'tone' => 'orange', 'icon' => 'zł'],
];

$tickets = [
    ['id' => '#CS-1048', 'customer' => 'Marek Nowak', 'subject' => 'Laptop nie uruchamia się', 'status' => 'W realizacji', 'status_class' => 'azure', 'date' => 'Dzisiaj, 10:24'],
    ['id' => '#CS-1047', 'customer' => 'Anna Wiśniewska', 'subject' => 'Konfiguracja drukarki', 'status' => 'Oczekuje', 'status_class' => 'yellow', 'date' => 'Dzisiaj, 09:12'],
    ['id' => '#CS-1046', 'customer' => 'Piotr Zieliński', 'subject' => 'Wymiana dysku SSD', 'status' => 'Zakończone', 'status_class' => 'green', 'date' => 'Wczoraj, 16:40'],
    ['id' => '#CS-1045', 'customer' => 'Firma ABC Sp. z o.o.', 'subject' => 'Przegląd stanowisk komputerowych', 'status' => 'Nowe', 'status_class' => 'blue', 'date' => 'Wczoraj, 14:05'],
];
?>
<div class="container-xl">
    <div class="row row-deck row-cards">
        <?php foreach ($stats as $stat): ?>
            <div class="col-sm-6 col-lg-3">
                <div class="card stat-card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div>
                                <div class="subheader"><?= e($stat['label']) ?></div>
                                <div class="h1 mb-0"><?= e($stat['value']) ?></div>
                            </div>
                            <div class="ms-auto">
                                <span class="avatar bg-<?= e($stat['tone']) ?>-lt text-<?= e($stat['tone']) ?>"><?= e($stat['icon']) ?></span>
                            </div>
                        </div>
                        <div class="text-secondary mt-3"><span class="text-green fw-medium"><?= e($stat['change']) ?></span> względem poprzedniego miesiąca</div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Ostatnie zgłoszenia</h3>
                    <div class="card-actions"><a href="#" class="btn btn-link">Zobacz wszystkie</a></div>
                </div>
                <div class="table-responsive">
                    <table class="table table-vcenter card-table">
                        <thead>
                        <tr>
                            <th>Zgłoszenie</th>
                            <th>Klient</th>
                            <th>Status</th>
                            <th>Data</th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($tickets as $ticket): ?>
                            <tr>
                                <td><a href="#" class="text-reset fw-medium"><?= e($ticket['id']) ?></a><div class="text-secondary small"><?= e($ticket['subject']) ?></div></td>
                                <td><?= e($ticket['customer']) ?></td>
                                <td><span class="badge bg-<?= e($ticket['status_class']) ?>-lt"><?= e($ticket['status']) ?></span></td>
                                <td class="text-secondary"><?= e($ticket['date']) ?></td>
                                <td class="text-end"><a href="#" class="btn btn-ghost-secondary btn-sm">Szczegóły</a></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card card-md">
                <div class="card-header"><h3 class="card-title">Aktywność zespołu</h3></div>
                <div class="card-body">
                    <div class="d-flex mb-4">
                        <span class="avatar avatar-sm bg-primary-lt text-primary">MK</span>
                        <div class="ms-3"><strong>Michał Kaczmarek</strong><div class="text-secondary small">zamknął zgłoszenie <a href="#">#CS-1046</a></div><div class="text-secondary small">12 min temu</div></div>
                    </div>
                    <div class="d-flex mb-4">
                        <span class="avatar avatar-sm bg-green-lt text-green">AW</span>
                        <div class="ms-3"><strong>Anna Wójcik</strong><div class="text-secondary small">dodała komentarz do <a href="#">#CS-1047</a></div><div class="text-secondary small">38 min temu</div></div>
                    </div>
                    <div class="d-flex">
                        <span class="avatar avatar-sm bg-orange-lt text-orange">PN</span>
                        <div class="ms-3"><strong>Paweł Nowicki</strong><div class="text-secondary small">przyjął nowe zgłoszenie</div><div class="text-secondary small">1 godz. temu</div></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-12">
            <div class="card card-md">
                <div class="card-header"><h3 class="card-title">Test połączenia z bazą danych</h3></div>
                <div class="card-body">
                    <div class="d-flex mb-4">
                        <?php
                            $conn = db();
                            $res = $conn->query("SELECT 1 + 1 as result");
                            $rows = $res->rowCount();
                            $arr = $res->fetch(PDO::FETCH_ASSOC);
                            if (!$arr) die("Błąd zapytania do bazy danych");
                        ?>
                        <div class="ms-3">
                            1 + 1 = <?=$arr['result']?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <h3 class="mb-1">Gotowy na kolejne zgłoszenia?</h3>
                            <p class="text-secondary mb-0">Dodaj nowe zgłoszenie serwisowe, aby rozpocząć pracę.</p>
                        </div>
                        <div class="col-auto"><a href="#" class="btn btn-primary">Dodaj zgłoszenie</a></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
