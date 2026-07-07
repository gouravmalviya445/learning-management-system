<?php require 'app/views/layouts/header.php'; ?>
<div class="auth-card">
    <h1 class="auth-card-title">New Password</h1>
    <p class="auth-card-subtitle">Enter your new secure password</p>
    <form method="POST" action="<?= url('/reset-password?token=' . sanitize($_GET['token'] ?? '')) ?>">
        <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
        <div class="form-group">
            <label class="form-label">New Password</label>
            <div class="position-relative">
                <input type="password" id="reset-password" name="password" class="form-control-custom pe-5" required minlength="6" placeholder="••••••••">
                <i class="bi bi-eye position-absolute" style="right: 12px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #64748B;" onclick="const pw = document.getElementById('reset-password'); if(pw.type === 'password') { pw.type = 'text'; this.classList.replace('bi-eye', 'bi-eye-slash'); } else { pw.type = 'password'; this.classList.replace('bi-eye-slash', 'bi-eye'); }"></i>
            </div>
        </div>
        <button type="submit" class="btn btn-primary w-100 py-2 mt-2">Update Password</button>
    </form>
</div>
<?php require 'app/views/layouts/footer.php'; ?>
