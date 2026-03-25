<div class="modal fade" id="formModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-header bg-danger text-white border-0">
                <h6 class="modal-title mb-0" id="modalTitle">Tambah Catatan</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-3">
                <input type="hidden" id="formId">
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label small fw-medium text-secondary-emphasis">Tanggal Mulai</label>
                        <input type="date" class="form-control form-control-sm" id="formStart">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-medium text-secondary-emphasis">Tanggal Selesai</label>
                        <input type="date" class="form-control form-control-sm" id="formEnd">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-medium text-secondary-emphasis">Siklus (Hari)</label>
                        <input type="number" class="form-control form-control-sm" id="formCycle" placeholder="cth: 28" min="1">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-medium text-secondary-emphasis">Gejala</label>
                        <select class="form-select form-select-sm" id="formSymptom">
                            <option value="Ringan">Ringan</option>
                            <option value="Kram">Kram</option>
                            <option value="Nyeri Punggung">Nyeri Punggung</option>
                            <option value="Pusing">Pusing</option>
                            <option value="Mood Swing">Mood Swing</option>
                            <option value="Kembung">Kembung</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-medium text-secondary-emphasis">Catatan</label>
                        <textarea class="form-control form-control-sm" id="formNote" rows="2" placeholder="Catatan tambahan..."></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer py-2 px-3 border-0">
                <button class="btn btn-sm rounded-pill px-3 btn-light border-secondary text-secondary" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-sm rounded-pill px-3 btn-danger text-white" onclick="handleCycle.saveData()">
                    <i class="bi bi-check-lg me-1"></i> Simpan
                </button>
            </div>
        </div>
    </div>
</div>