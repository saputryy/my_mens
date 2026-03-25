const appState = {
    currentUser: null,
    dataTable:   null,
    formModal:   null,
    swalConfig:  { confirmButtonColor: '#dc3545' }
};

function api(data) {
    return $.post('index.php', data);
}

const handleAuth = {
    switchTab(tab) {
        const isLogin = tab === 'login';
        $('#loginForm').toggleClass('d-none', !isLogin);
        $('#registerForm').toggleClass('d-none', isLogin);
        $('#tabLogin').toggleClass('active', isLogin).css('background-color', isLogin ? '#f0f0f0' : 'transparent');
        $('#tabRegister').toggleClass('active', !isLogin).css('background-color', !isLogin ? '#f0f0f0' : 'transparent');
    },

    doLogin() {
        const email = $('#loginEmail').val().trim();
        const pass  = $('#loginPassword').val().trim();
        if (!email || !pass) {
            Swal.fire({ ...appState.swalConfig, icon: 'warning', title: 'Perhatian', text: 'Email dan password wajib diisi.' });
            return;
        }
        api({ action: 'login', email, password: pass }).done(res => {
            if (!res.ok) {
                Swal.fire({ ...appState.swalConfig, icon: 'error', title: 'Gagal', text: res.msg });
                return;
            }
            appState.currentUser = res.user;
            $('#navUserName').text(res.user.nama);
            $('#authSection').addClass('d-none');
            $('#mainSection').removeClass('d-none');
            handleUI.initTable();
        });
    },

    doRegister() {
        const nama  = $('#regName').val().trim();
        const dob   = $('#regDob').val();
        const email = $('#regEmail').val().trim();
        const pass  = $('#regPassword').val().trim();
        if (!nama || !dob || !email || !pass) {
            Swal.fire({ ...appState.swalConfig, icon: 'warning', title: 'Perhatian', text: 'Semua kolom wajib diisi.' });
            return;
        }
        api({ action: 'register', nama, dob, email, password: pass }).done(res => {
            if (!res.ok) {
                Swal.fire({ ...appState.swalConfig, icon: 'error', title: 'Gagal', text: res.msg });
                return;
            }
            $('#regName, #regDob, #regEmail, #regPassword').val('');
            Swal.fire({ ...appState.swalConfig, icon: 'success', title: 'Berhasil', text: 'Akun berhasil dibuat. Silakan masuk.' })
                .then(() => this.switchTab('login'));
        });
    },

    doLogout() {
        Swal.fire({
            ...appState.swalConfig,
            icon:              'question',
            title:             'Keluar?',
            text:              'Anda yakin ingin keluar?',
            showCancelButton:  true,
            confirmButtonText: 'Ya, Keluar',
            cancelButtonText:  'Batal'
        }).then(result => {
            if (!result.isConfirmed) return;
            appState.currentUser = null;
            if (appState.dataTable) {
                appState.dataTable.destroy();
                appState.dataTable = null;
            }
            $('#tableBody').empty();
            $('#loginEmail, #loginPassword').val('');
            $('#mainSection').addClass('d-none');
            $('#authSection').removeClass('d-none');
            this.switchTab('login');
        });
    }
};

const handleUI = {
    calcDuration(start, end) {
        if (!start || !end) return '-';
        const diff = (new Date(end) - new Date(start)) / 86400000;
        return diff >= 0 ? diff + 1 : '-';
    },

    buildTableRow(record, index) {
        const duration = this.calcDuration(record.tanggal_mulai, record.tanggal_selesai);
        return `<tr>
            <td class="text-center">${index + 1}</td>
            <td>${record.tanggal_mulai}</td>
            <td>${record.tanggal_selesai}</td>
            <td class="text-center">${duration}</td>
            <td class="text-center">${record.siklus}</td>
            <td><span class="badge bg-light text-secondary">${record.gejala}</span></td>
            <td class="text-truncate" style="max-width:140px;">${record.catatan}</td>
            <td class="text-center">
                <button class="btn btn-sm rounded-pill py-0 px-2 me-1 btn-light border-secondary text-secondary" onclick="handleCycle.openEditModal(${record.id})" title="Edit"><i class="bi bi-pencil-fill"></i></button>
                <button class="btn btn-sm rounded-pill py-0 px-2 btn-light border-secondary text-secondary" onclick="handleCycle.deleteData(${record.id})" title="Hapus"><i class="bi bi-trash-fill"></i></button>
            </td>
        </tr>`;
    },

    renderTable() {
        if (appState.dataTable) {
            appState.dataTable.destroy();
            appState.dataTable = null;
        }
        $('#tableBody').empty();
        api({ action: 'get_cycles', user_id: appState.currentUser.id }).done(res => {
            if (!res.ok) return;
            res.data.forEach((record, index) => $('#tableBody').append(this.buildTableRow(record, index)));
            appState.cycles    = res.data;
            appState.dataTable = new DataTable('#cycleTable', {
                pageLength: 10,
                language: {
                    search:      'Cari:',
                    lengthMenu:  'Tampilkan _MENU_ data',
                    info:        'Data _START_–_END_ dari _TOTAL_',
                    infoEmpty:   'Tidak ada data',
                    zeroRecords: 'Data tidak ditemukan',
                    paginate:    { previous: '‹', next: '›' }
                }
            });
        });
    },

    initTable() {
        appState.formModal = new bootstrap.Modal(document.getElementById('formModal'));
        this.renderTable();
    }
};

const handleCycle = {
    openAddModal() {
        $('#modalTitle').text('Tambah Catatan');
        $('#formId, #formStart, #formEnd, #formNote').val('');
        $('#formCycle').val(28);
        $('#formSymptom').val('Ringan');
        appState.formModal.show();
    },

    openEditModal(id) {
        const record = appState.cycles.find(x => x.id == id);
        if (!record) return;
        $('#modalTitle').text('Edit Catatan');
        $('#formId').val(record.id);
        $('#formStart').val(record.tanggal_mulai);
        $('#formEnd').val(record.tanggal_selesai);
        $('#formCycle').val(record.siklus);
        $('#formSymptom').val(record.gejala);
        $('#formNote').val(record.catatan);
        appState.formModal.show();
    },

    saveData() {
        const id      = $('#formId').val();
        const start   = $('#formStart').val();
        const end     = $('#formEnd').val();
        const cycle   = $('#formCycle').val();
        const symptom = $('#formSymptom').val();
        const note    = $('#formNote').val().trim();
        if (!start || !end || !cycle) {
            Swal.fire({ ...appState.swalConfig, icon: 'warning', title: 'Perhatian', text: 'Tanggal mulai, selesai, dan siklus wajib diisi.' });
            return;
        }
        if (new Date(end) < new Date(start)) {
            Swal.fire({ ...appState.swalConfig, icon: 'error', title: 'Error', text: 'Tanggal selesai tidak boleh sebelum tanggal mulai.' });
            return;
        }
        api({ action: 'save_cycle', user_id: appState.currentUser.id, id, start, end, cycle, symptom, note }).done(res => {
            if (!res.ok) return;
            appState.formModal.hide();
            handleUI.renderTable();
            Swal.fire({ ...appState.swalConfig, icon: 'success', title: 'Berhasil', text: id ? 'Data berhasil diperbarui.' : 'Data berhasil ditambahkan.', timer: 1800, showConfirmButton: false });
        });
    },

    deleteData(id) {
        Swal.fire({
            ...appState.swalConfig,
            icon:              'warning',
            title:             'Hapus Data?',
            text:              'Data yang dihapus tidak dapat dikembalikan.',
            showCancelButton:  true,
            confirmButtonText: 'Hapus',
            cancelButtonText:  'Batal'
        }).then(result => {
            if (!result.isConfirmed) return;
            api({ action: 'delete_cycle', user_id: appState.currentUser.id, id }).done(res => {
                if (!res.ok) return;
                handleUI.renderTable();
                Swal.fire({ ...appState.swalConfig, icon: 'success', title: 'Dihapus', text: 'Data berhasil dihapus.', timer: 1500, showConfirmButton: false });
            });
        });
    }
};