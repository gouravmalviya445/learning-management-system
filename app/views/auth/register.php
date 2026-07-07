<?php require 'app/views/layouts/header.php'; ?>
<div class="auth-card">
    <div class="text-center mb-4">
        <i class="bi bi-person-plus text-primary" style="font-size: 2.5rem;"></i>
    </div>
    <h1 class="auth-card-title">Create an account</h1>
    <p class="auth-card-subtitle">Start your learning journey today</p>
    
    <?php if(!empty($error)): ?>
        <div class="alert-custom alert-danger-custom">
            <i class="bi bi-exclamation-circle-fill"></i>
            <?= $error ?>
        </div>
    <?php endif; ?>
    
    <form method="POST" action="<?= url('/register') ?>">
        <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
        <div class="form-group">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control-custom" required placeholder="Jane Doe">
        </div>
        <div class="form-group">
            <label class="form-label">Email address</label>
            <input type="email" name="email" class="form-control-custom" required placeholder="name@example.com">
        </div>
        <div class="form-group">
            <label class="form-label">Password</label>
            <div class="position-relative">
                <input type="password" id="reg-password" name="password" class="form-control-custom pe-5" required minlength="6" placeholder="••••••••">
                <i class="bi bi-eye position-absolute" style="right: 12px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #64748B;" onclick="const pw = document.getElementById('reg-password'); if(pw.type === 'password') { pw.type = 'text'; this.classList.replace('bi-eye', 'bi-eye-slash'); } else { pw.type = 'password'; this.classList.replace('bi-eye-slash', 'bi-eye'); }"></i>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">I am a...</label>
            <select name="role" class="form-control-custom" required>
                <option value="Student">Student (Learn)</option>
                <option value="Instructor">Instructor (Teach)</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary w-100 py-2 mt-2">Create account</button>
        <div class="text-center mt-4 text-muted small">
            Already have an account? <a href="<?= url('/login') ?>" class="fw-medium">Sign in</a>
        </div>
    </form>
</div>
<?php require 'app/views/layouts/footer.php'; ?>
