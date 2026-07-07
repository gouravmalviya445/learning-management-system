<?php require 'app/views/layouts/header.php'; ?>
<div class="breadcrumb-custom">
    <a href="<?= url('/instructor/courses') ?>">Courses</a>
    <span class="breadcrumb-separator">/</span>
    <span class="breadcrumb-current"><?= sanitize($course['title']) ?></span>
</div>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-bold fs-4 m-0">Course Modules</h1>
</div>

<div class="panel">
    <div class="panel-header">
        <h2 class="panel-title">Add New Module</h2>
    </div>
    <div class="panel-body">
        <form action="<?= url('/instructor/modules/create') ?>" method="POST" class="row g-3 align-items-end">
            <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
            <input type="hidden" name="course_id" value="<?= sanitize($course['id']) ?>">
            <div class="col-md-7">
                <label class="form-label">Module Title</label>
                <input type="text" name="title" class="form-control-custom" placeholder="e.g., Week 1: Basics" required>
            </div>
            <div class="col-md-2">
                <label class="form-label">Order</label>
                <input type="number" name="module_order" class="form-control-custom" value="<?= count($modules)+1 ?>" required>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">Add Module</button>
            </div>
        </form>
    </div>
</div>

<?php if(empty($modules)): ?>
    <div class="alert-custom alert-info-custom shadow-sm"><i class="bi bi-info-circle me-2"></i>No modules created yet. Start by adding one above.</div>
<?php else: ?>
    <div class="row">
        <?php foreach($modules as $m): ?>
        <div class="col-12 mb-3">
            <div class="panel mb-0 card-hover">
                <div class="panel-body d-flex justify-content-between align-items-center py-3">
                    <div class="d-flex align-items-center gap-3">
                        <span class="status-badge badge-primary">Module <?= sanitize($m['module_order']) ?></span>
                        <span class="fw-bold fs-5 text-dark"><?= sanitize($m['title']) ?></span>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="<?= url('/instructor/lessons?module_id=' . $m['id']) ?>" class="btn btn-primary btn-sm"><i class="bi bi-book"></i> Manage Lessons</a>
                        <form action="<?= url('/instructor/modules/delete') ?>" method="POST" class="m-0" onsubmit="return confirm('Delete this module and ALL its lessons?');">
                            <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                            <input type="hidden" name="id" value="<?= sanitize($m['id']) ?>">
                            <input type="hidden" name="course_id" value="<?= sanitize($course['id']) ?>">
                            <button type="submit" class="btn btn-outline btn-sm"><i class="bi bi-trash text-danger"></i></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?php require 'app/views/layouts/footer.php'; ?>
