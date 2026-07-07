<?php require 'app/views/layouts/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-bold fs-4 m-0">Admin Overview</h1>
</div>
<div class="stats-grid mb-5">
    <div class="stat-card">
        <div class="stat-icon" style="color: #2563EB; background: #DBEAFE;"><i class="bi bi-people"></i></div>
        <div class="stat-details">
            <h3><?= count($users) ?></h3>
            <p>Total Users</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="color: #059669; background: #D1FAE5;"><i class="bi bi-journal-text"></i></div>
        <div class="stat-details">
            <h3><?= count($courses) ?></h3>
            <p>Total Courses</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="color: #D97706; background: #FEF3C7;"><i class="bi bi-tags"></i></div>
        <div class="stat-details">
            <h3><?= count($categories) ?></h3>
            <p>Categories</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="color: #7C3AED; background: #EDE9FE;"><i class="bi bi-mortarboard"></i></div>
        <div class="stat-details">
            <h3><?= count($enrollments) ?></h3>
            <p>Total Enrollments</p>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="panel h-100">
            <div class="panel-header d-flex justify-content-between align-items-center">
                <h2 class="panel-title fs-5 m-0">User Distribution</h2>
                <a href="<?= url('/admin/users') ?>" class="btn btn-sm btn-outline">Manage</a>
            </div>
            <div class="list-group list-group-flush border-0">
                <div class="list-group-item d-flex justify-content-between align-items-center py-4 border-bottom border-light">
                    <div class="d-flex align-items-center gap-3">
                        <div class="d-flex align-items-center justify-content-center rounded" style="width: 40px; height: 40px; background: #F1F5F9; color: #475569;">
                            <i class="bi bi-person-badge fs-5"></i>
                        </div>
                        <span class="fw-medium text-dark">Students</span>
                    </div>
                    <span class="badge bg-secondary rounded-pill fs-6 px-3 py-2"><?= $student_count ?></span>
                </div>
                <div class="list-group-item d-flex justify-content-between align-items-center py-4 border-bottom border-light">
                    <div class="d-flex align-items-center gap-3">
                        <div class="d-flex align-items-center justify-content-center rounded" style="width: 40px; height: 40px; background: #F1F5F9; color: #475569;">
                            <i class="bi bi-person-workspace fs-5"></i>
                        </div>
                        <span class="fw-medium text-dark">Instructors</span>
                    </div>
                    <span class="badge bg-secondary rounded-pill fs-6 px-3 py-2"><?= $instructor_count ?></span>
                </div>
                <div class="list-group-item d-flex justify-content-between align-items-center py-4">
                    <div class="d-flex align-items-center gap-3">
                        <div class="d-flex align-items-center justify-content-center rounded" style="width: 40px; height: 40px; background: #FEE2E2; color: #DC2626;">
                            <i class="bi bi-shield-lock fs-5"></i>
                        </div>
                        <span class="fw-medium text-dark">Administrators</span>
                    </div>
                    <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill fs-6 px-3 py-2"><?= $admin_count ?></span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-7">
        <div class="panel h-100">
            <div class="panel-header d-flex justify-content-between align-items-center">
                <h2 class="panel-title fs-5 m-0">Recent Enrollments</h2>
                <a href="<?= url('/admin/enrollments') ?>" class="btn btn-sm btn-outline">View All</a>
            </div>
            <div class="list-group list-group-flush border-0">
                <?php foreach($recent_enrollments as $e): ?>
                <div class="list-group-item py-3 border-bottom border-light">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="fw-bold text-dark"><i class="bi bi-person-circle me-2 text-muted"></i><?= sanitize($e['student_name']) ?></span>
                        <span class="small text-muted" style="font-size: 0.8rem;"><i class="bi bi-clock me-1"></i><?= date('M j, g:i A', strtotime($e['enrolled_at'])) ?></span>
                    </div>
                    <div class="text-secondary small ms-4"><span class="badge bg-primary bg-opacity-10 text-primary me-2 border-0">Enrolled In</span> <?= sanitize($e['course_title']) ?></div>
                </div>
                <?php endforeach; ?>
                <?php if(empty($recent_enrollments)): ?>
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                        No enrollments recorded yet.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php require 'app/views/layouts/footer.php'; ?>
