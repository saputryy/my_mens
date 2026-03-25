<div id="authSection">
    <div class="min-vh-100 d-flex align-items-center justify-content-center bg-light">
        <div class="card shadow-lg border-0 rounded-4" style="width:100%;max-width:420px;">
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    <i class="bi bi-heart-pulse-fill text-danger" style="font-size:2.8rem;"></i>
                    <h4 class="fw-semibold mt-2 text-secondary">MyMens</h4>
                    <p class="small mb-0 text-secondary-emphasis">Catatan Siklus Menstruasi</p>
                </div>
                <ul class="nav nav-tabs justify-content-center mb-4 border-0" id="authTabs">
                    <li class="nav-item">
                        <button class="nav-link active rounded-pill me-2" id="tabLogin" onclick="handleAuth.switchTab('login')" style="background-color:#f0f0f0;border:none;">Masuk</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link rounded-pill" id="tabRegister" onclick="handleAuth.switchTab('register')" style="background-color:transparent;border:none;">Daftar</button>
                    </li>
                </ul>
                <div id="loginForm">
                    <div class="mb-3">
                        <label class="form-label small fw-medium text-secondary-emphasis">Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-end-0 text-danger"><i class="bi bi-envelope"></i></span>
                            <input type="email" class="form-control border-start-0 ps-0" id="loginEmail" placeholder="megasaputri@gmail.com">
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-medium text-secondary-emphasis">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-end-0 text-danger"><i class="bi bi-lock"></i></span>
                            <input type="password" class="form-control border-start-0 ps-0" id="loginPassword" placeholder="••••••••">
                        </div>
                    </div>
                    <button class="btn btn-danger w-100 rounded-pill" onclick="handleAuth.doLogin()">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                    </button>
                </div>
                <div id="registerForm" class="d-none">
                    <div class="mb-3">
                        <label class="form-label small fw-medium text-secondary-emphasis">Nama Lengkap</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-end-0 text-danger"><i class="bi bi-person"></i></span>
                            <input type="text" class="form-control border-start-0 ps-0" id="regName" placeholder="Mega Saputri">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-medium text-secondary-emphasis">Tanggal Lahir</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-end-0 text-danger"><i class="bi bi-calendar"></i></span>
                            <input type="date" class="form-control border-start-0 ps-0" id="regDob">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-medium text-secondary-emphasis">Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-end-0 text-danger"><i class="bi bi-envelope"></i></span>
                            <input type="email" class="form-control border-start-0 ps-0" id="regEmail" placeholder="megasaputri@gmail.com">
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-medium text-secondary-emphasis">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-end-0 text-danger"><i class="bi bi-lock"></i></span>
                            <input type="password" class="form-control border-start-0 ps-0" id="regPassword" placeholder="••••••••">
                        </div>
                    </div>
                    <button class="btn btn-secondary w-100 rounded-pill" onclick="handleAuth.doRegister()">
                        <i class="bi bi-person-plus me-1"></i> Daftar Sekarang
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>