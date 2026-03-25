<div id="mainSection" class="d-none">
    <nav class="navbar navbar-expand-lg py-2 px-3 bg-white border-bottom">
        <span class="navbar-brand fw-semibold text-secondary">
            <i class="bi bi-heart-pulse-fill me-1 text-danger"></i> MyMens
        </span>
        <div class="ms-auto d-flex align-items-center gap-2">
            <span class="small text-secondary-emphasis" id="navUserName"></span>
            <button class="btn btn-sm rounded-pill px-3 btn-light border-secondary text-secondary" onclick="handleAuth.doLogout()">
                <i class="bi bi-box-arrow-right"></i> Keluar
            </button>
        </div>
    </nav>
    <div class="container py-4">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h5 class="fw-semibold mb-0 text-secondary-emphasis">Catatan Siklus Menstruasi</h5>
            <button class="btn btn-danger rounded-pill px-3" onclick="handleCycle.openAddModal()">
                <i class="bi bi-plus-lg me-1"></i> Tambah
            </button>
        </div>
        <div class="card border-0 rounded-4 shadow-sm">
            <div class="card-body p-3">
                <div class="table-responsive">
                    <table id="cycleTable" class="table table-sm table-bordered table-hover align-middle w-100">
                        <thead>
                            <tr class="bg-light">
                                <th>No</th>
                                <th>Tgl Mulai</th>
                                <th>Tgl Selesai</th>
                                <th>Durasi (Hari)</th>
                                <th>Siklus (Hari)</th>
                                <th>Gejala</th>
                                <th>Catatan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>