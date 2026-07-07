<?php require 'app/views/layouts/header.php'; ?>
<div class="panel bg-white text-dark mb-5 border-0 shadow-sm" style="background-image: linear-gradient(120deg, #fdfbfb 0%, #ebedee 100%);">
    <div class="panel-body p-4 p-md-5 d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1 class="fw-bold fs-2 m-0 text-dark">Welcome back, <?= sanitize($_SESSION['name']) ?></h1>
            <p class="text-secondary mt-2 mb-0">Continue your learning journey today.</p>
        </div>
        <a href="<?= url('/student/courses') ?>" class="btn btn-primary">Browse Courses</a>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold fs-4 m-0">Your Enrolled Courses</h3>
</div>

<div class="course-grid">
    <?php foreach($enrolled_courses as $c): ?>
    <div class="course-card">
        <img src="<?= url('/uploads/' . $c['thumbnail']) ?>" class="course-thumbnail" alt="Thumbnail">
        <div class="course-content">
            <h5 class="course-title"><?= sanitize($c['title']) ?></h5>
            <div class="course-instructor"><i class="bi bi-person"></i> <?= sanitize($c['instructor_name']) ?></div>
            
            <?php
                $prog_pct = $c['total_lessons'] > 0 ? round(($c['completed_lessons'] / $c['total_lessons']) * 100) : 0;
            ?>
            <div class="course-progress mt-3">
                <div class="d-flex justify-content-between small text-secondary mb-1 fw-medium">
                    <span>Progress</span>
                    <span><?= $prog_pct ?>%</span>
                </div>
                <div class="progress-bar-bg">
                    <div class="progress-bar-fill" style="width: <?= $prog_pct ?>%"></div>
                </div>
            </div>
        </div>
        <div class="course-actions">
            <a href="<?= url('/student/course?id=' . $c['id']) ?>" class="btn btn-primary w-100">Continue Learning</a>
        </div>
    </div>
    <?php endforeach; ?>
    <?php if(empty($enrolled_courses)): ?>
        <div class="col-12 w-100" style="grid-column: 1 / -1;">
            <div class="panel text-center py-5 text-muted shadow-sm">
                <i class="bi bi-journal-richtext fs-1 d-block mb-3"></i>
                You are not enrolled in any courses.
            </div>
        </div>
    <?php endif; ?>
</div>
<?php require 'app/views/layouts/footer.php'; ?>
