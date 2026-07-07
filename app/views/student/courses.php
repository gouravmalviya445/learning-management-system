<?php require 'app/views/layouts/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-bold fs-4 m-0">Explore Courses</h1>
</div>

<div class="course-grid">
    <?php foreach($courses as $c): ?>
    <div class="course-card">
        <img src="<?= url('/uploads/' . $c['thumbnail']) ?>" class="course-thumbnail" alt="Thumbnail">
        <div class="course-content">
            <div class="mb-2">
                <span class="status-badge badge-secondary"><?= sanitize($c['category_name'] ?? 'Uncategorized') ?></span>
            </div>
            <h5 class="course-title"><?= sanitize($c['title']) ?></h5>
            <div class="course-instructor"><i class="bi bi-person"></i> <?= sanitize($c['instructor_name']) ?></div>
            <p class="course-description"><?= sanitize($c['description']) ?></p>
        </div>
        <div class="course-actions">
            <a href="<?= url('/student/course?id=' . $c['id']) ?>" class="btn btn-outline w-100">View Course</a>
        </div>
    </div>
    <?php endforeach; ?>
    <?php if(empty($courses)): ?>
        <div class="col-12 w-100" style="grid-column: 1 / -1;">
            <div class="panel text-center py-5 text-muted shadow-sm">
                <i class="bi bi-journal-x fs-1 d-block mb-3"></i>
                No courses published yet.
            </div>
        </div>
    <?php endif; ?>
</div>
<?php require 'app/views/layouts/footer.php'; ?>
