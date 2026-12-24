<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';
require_admin();

$judulHalaman = 'Beranda';
require BASE_PATH . '/app/views/layouts/admin_header.php';
?>

<div class="row g-3 mb-3">
    <div class="col-6 col-xl-3">
        <div class="panel stat">
            <div class="num">3</div>
            <div class="lbl">Kandidat</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="panel stat">
            <div class="num">642</div>
            <div class="lbl">Pemilih terdaftar</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="panel stat hl">
            <div class="num">418</div>
            <div class="lbl">Sudah memilih</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="panel stat">
            <div class="num">224</div>
            <div class="lbl">Belum memilih</div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-xl-7">
        <div class="panel h-100">
            <div class="panel-head">
                <h2>Perolehan suara sementara</h2><span class="text-secondary small">418 suara masuk</span>
            </div>
            <div class="p-3 p-lg-4 d-flex flex-column gap-4">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-2"><span class="cand-no">2</span><strong>Raka Pratama &amp; Salsabila Nur</strong><span class="ms-auto fw-bold">187 <span class="text-secondary fw-normal">(44,7%)</span></span></div>
                    <div class="progress">
                        <div class="progress-bar lead" style="width:44.7%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-5">
        <div class="panel h-100">
            <div class="panel-head">
                <h2>Partisipasi</h2><span class="fw-bold">65,1%</span>
            </div>
            <div class="p-3 p-lg-4">
                <div class="progress mb-4" style="height:1rem">
                    <div class="progress-bar" style="width:65.1%"></div>
                </div>
                <h3 class="h6 fw-bold">Aktivitas terbaru</h3>
                <ul class="list-unstyled mb-0 small">
                    <li class="d-flex justify-content-between py-2 border-bottom"><span>Ahmad Fauzi (X RPL 1) memberikan suara</span><span class="text-secondary">09.42</span></li>
                    <li class="d-flex justify-content-between py-2 border-bottom"><span>Siti Aisyah (XI TKR A) memberikan suara</span><span class="text-secondary">09.40</span></li>
                    <li class="d-flex justify-content-between py-2 border-bottom"><span>Budi Santoso (X Akuntansi) memberikan suara</span><span class="text-secondary">09.37</span></li>
                    <li class="d-flex justify-content-between py-2"><span>Rina Wulandari (XI TKR B) memberikan suara</span><span class="text-secondary">09.35</span></li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php require BASE_PATH . '/app/views/layouts/admin_footer.php'; ?>
