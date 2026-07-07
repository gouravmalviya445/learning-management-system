<?php require 'app/views/layouts/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-bold fs-4 m-0">My Courses</h1>
</div>

<div class="panel">
    <div class="panel-header">
        <h2 class="panel-title"><i class="bi bi-plus-circle me-2"></i>Create New Course</h2>
    </div>
    <div class="panel-body">
        <form action="<?= url('/instructor/courses/create') ?>" method="POST" enctype="multipart/form-data" class="row g-3">
            <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
            
            <div class="col-md-12">
                <label class="form-label">Course Title</label>
                <input type="text" name="title" class="form-control-custom" required placeholder="e.g., Introduction to Python">
            </div>
            
            <div class="col-md-4">
                <label class="form-label">Category</label>
                <select name="category_id" class="form-control-custom">
                    <option value="">-- Select Category --</option>
                    <?php foreach($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>"><?= sanitize($cat['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="col-md-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-control-custom">
                    <option value="Draft">Draft</option>
                    <option value="Published">Published</option>
                </select>
            </div>
            
            <div class="col-md-4">
                <label class="form-label">Thumbnail Image</label>
                <input type="file" name="thumbnail" class="form-control-custom bg-white" accept="image/*">
            </div>
            
            <div class="col-12">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control-custom" rows="3" placeholder="What will students learn?"></textarea>
            </div>
            
            <div class="col-12 mt-4">
                <button type="submit" class="btn btn-primary px-4">Save Course</button>
            </div>
        </form>
    </div>
</div>

<h4 class="fw-bold mb-4 mt-5 fs-5">Your Created Courses</h4>
<div class="course-grid">
    <?php foreach($courses as $c): ?>
    <div class="course-card">
        <img src="<?= url('/uploads/' . $c['thumbnail']) ?>" class="course-thumbnail" alt="Thumbnail">
        <div class="course-content d-flex flex-column">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <span class="status-badge badge-secondary"><?= sanitize($c['category_name'] ?? 'Uncategorized') ?></span>
                <span class="status-badge <?= $c['status'] === 'Published' ? 'badge-success' : 'badge-warning' ?>"><?= sanitize($c['status']) ?></span>
            </div>
            <h5 class="course-title"><?= sanitize($c['title']) ?></h5>
            <p class="course-description mb-2"><?= sanitize($c['description']) ?></p>
            <div class="text-secondary small fw-medium mt-auto pt-2"><i class="bi bi-people"></i> <?= $c['enrolled_students_count'] ?> enrolled student<?= $c['enrolled_students_count'] == 1 ? '' : 's' ?></div>
        </div>
        <div class="course-actions">
            <a href="<?= url('/instructor/modules?course_id=' . $c['id']) ?>" class="btn btn-primary btn-sm w-100 me-2"><i class="bi bi-collection me-1"></i> Curriculum</a>
            <form action="<?= url('/instructor/courses/delete') ?>" method="POST" onsubmit="return confirm('Delete this course?');" class="m-0">
                <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                <input type="hidden" name="id" value="<?= sanitize($c['id']) ?>">
                <button type="submit" class="btn btn-outline btn-sm px-2 text-danger border-0"><i class="bi bi-trash"></i></button>
            </form>
        </div>
    </div>
    <?php endforeach; ?>
    <?php if(empty($courses)): ?>
        <div class="col-12 w-100" style="grid-column: 1 / -1;">
            <div class="panel text-center py-5 text-muted">
                <i class="bi bi-journal-plus fs-1 d-block mb-3"></i>
                You haven't created any courses yet.
            </div>
        </div>
    <?php endif; ?>
</div>
<?php require 'app/views/layouts/footer.php'; ?>
