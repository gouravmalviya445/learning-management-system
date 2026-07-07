<?php require 'app/views/layouts/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-bold fs-4 m-0">Platform Settings</h1>
</div>

<div class="panel" style="max-width: 600px;">
    <div class="panel-header">
        <h2 class="panel-title">General Settings</h2>
    </div>
    <div class="panel-body">
        <form action="<?= url('/admin/settings') ?>" method="POST">
            <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
            
            <div class="form-group">
                <label class="form-label">Site Name</label>
                <input type="text" name="site_name" class="form-control-custom" value="<?= sanitize($settings['site_name'] ?? 'LearnHub LMS') ?>" required>
                <div class="form-hint">This will be displayed in the header and emails.</div>
            </div>
            
            <div class="form-group mt-4">
                <div class="form-check form-switch d-flex align-items-center gap-2">
                    <input class="form-check-input" type="checkbox" role="switch" id="allow_reg" name="allow_registration" value="1" <?= (isset($settings['allow_registration']) && $settings['allow_registration'] == '1') ? 'checked' : '' ?> style="transform: scale(1.2); cursor: pointer;">
                    <label class="form-check-label fw-medium m-0" for="allow_reg" style="cursor: pointer;">Allow User Registration</label>
                </div>
                <div class="form-hint mt-2 ms-4 ps-2">If disabled, new students and instructors cannot sign up.</div>
            </div>
            
            <div class="mt-4 pt-4 border-top">
                <button type="submit" class="btn btn-primary">Save Settings</button>
            </div>
        </form>
    </div>
</div>
<?php require 'app/views/layouts/footer.php'; ?>
