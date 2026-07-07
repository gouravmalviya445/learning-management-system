<?php require 'app/views/layouts/header.php'; ?>
<div class="auth-card">
    <h1 class="auth-card-title">Reset Password</h1>
    <p class="auth-card-subtitle">Enter your email to receive a reset link</p>
    <form method="POST" action="<?= url('/forgot-password') ?>">
        <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
        <div class="form-group">
            <label class="form-label">Email address</label>
            <input type="email" name="email" class="form-control-custom" required placeholder="name@example.com">
        </div>
        <button type="submit" class="btn btn-primary w-100 py-2 mt-2">Send Reset Link</button>
        <div class="text-center mt-4 text-muted small">
            <a href="<?= url('/login') ?>" class="fw-medium"><i class="bi bi-arrow-left"></i> Back to sign in</a>
        </div>
    </form>
</div>
<?php require 'app/views/layouts/footer.php'; ?>
