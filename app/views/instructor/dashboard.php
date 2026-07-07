<?php require 'app/views/layouts/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-bold fs-4 m-0">Instructor Dashboard</h1>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon"><i class="bi bi-journal-text"></i></div>
        <div class="stat-details">
            <h3><?= count($courses) ?></h3>
            <p>My Courses</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="bi bi-people"></i></div>
        <div class="stat-details">
            <h3><?= $total_students ?></h3>
            <p>Total Students</p>
        </div>
    </div>
</div>

<h4 class="fw-bold mb-3 fs-5">Recent Courses</h4>
<div class="panel">
    <div class="list-group list-group-flush rounded border-0">
        <?php $recent = array_slice($courses, 0, 5); foreach($recent as $c): ?>
        <a href="<?= url('/instructor/modules?course_id=' . $c['id']) ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3 border-bottom border-light">
            <div class="d-flex align-items-center gap-3">
                <img src="<?= url('/uploads/' . $c['thumbnail']) ?>" class="rounded" style="width: 48px; height: 48px; object-fit: cover;">
                <div>
                    <h6 class="mb-1 fw-bold text-dark"><?= sanitize($c['title']) ?></h6>
                    <div>
                        <span class="status-badge <?= $c['status'] === 'Published' ? 'badge-success' : 'badge-warning' ?>"><?= sanitize($c['status']) ?></span>
                        <span class="text-secondary small ms-2"><i class="bi bi-people"></i> <?= $c['enrolled_students_count'] ?> enrolled</span>
                    </div>
                </div>
            </div>
            <i class="bi bi-chevron-right text-muted"></i>
        </a>
        <?php endforeach; ?>
        <?php if(empty($courses)): ?>
            <div class="list-group-item text-center py-5 text-muted border-0">No courses yet.</div>
        <?php endif; ?>
    </div>
</div>
<?php require 'app/views/layouts/footer.php'; ?>
