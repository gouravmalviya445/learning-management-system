<?php require 'app/views/layouts/header.php'; ?>
<div class="auth-card">
    <div class="text-center mb-4">
        <i class="bi bi-mortarboard-fill text-primary" style="font-size: 2.5rem;"></i>
    </div>
    <h1 class="auth-card-title">Welcome back</h1>
    <p class="auth-card-subtitle">Sign in to your LearnHub account</p>
    
    <?php if(!empty($error)): ?>
        <div class="alert-custom alert-danger-custom">
            <i class="bi bi-exclamation-circle-fill"></i>
            <?= $error ?>
        </div>
    <?php endif; ?>
    
    <form method="POST" action="<?= url('/login') ?>">
        <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
        <div class="form-group">
            <label class="form-label">Email address</label>
            <input type="email" name="email" class="form-control-custom" required placeholder="name@example.com">
        </div>
        <div class="form-group">
            <div class="d-flex justify-content-between">
                <label class="form-label">Password</label>
                <a href="<?= url('/forgot-password') ?>" class="small fw-medium">Forgot password?</a>
            </div>
            <div class="position-relative">
                <input type="password" id="login-password" name="password" class="form-control-custom pe-5" required placeholder="••••••••">
                <i class="bi bi-eye position-absolute" style="right: 12px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #64748B;" onclick="const pw = document.getElementById('login-password'); if(pw.type === 'password') { pw.type = 'text'; this.classList.replace('bi-eye', 'bi-eye-slash'); } else { pw.type = 'password'; this.classList.replace('bi-eye-slash', 'bi-eye'); }"></i>
            </div>
        </div>
        <button type="submit" class="btn btn-primary w-100 py-2 mt-2">Sign in</button>
        <div class="text-center mt-4 text-muted small">
            Don't have an account? <a href="<?= url('/register') ?>" class="fw-medium">Register</a>
        </div>
    </form>
</div>
<?php require 'app/views/layouts/footer.php'; ?>
