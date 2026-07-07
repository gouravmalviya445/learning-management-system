<?php require 'app/views/layouts/header.php'; ?>
<div class="breadcrumb-custom">
    <a href="<?= url('/instructor/courses') ?>">Courses</a>
    <span class="breadcrumb-separator">/</span>
    <a href="<?= url('/instructor/modules?course_id=' . $course['id']) ?>"><?= sanitize($course['title']) ?></a>
    <span class="breadcrumb-separator">/</span>
    <span class="breadcrumb-current"><?= sanitize($module['title']) ?></span>
</div>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-bold fs-4 m-0">Lessons: <?= sanitize($module['title']) ?></h1>
</div>

<div class="panel">
    <div class="panel-header">
        <h2 class="panel-title">Add New Lesson</h2>
    </div>
    <div class="panel-body">
        <form action="<?= url('/instructor/lessons/create') ?>" method="POST" enctype="multipart/form-data" class="row g-4">
            <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
            <input type="hidden" name="module_id" value="<?= sanitize($module['id']) ?>">
            
            <div class="col-md-9">
                <label class="form-label">Lesson Title</label>
                <input type="text" name="title" class="form-control-custom" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Order</label>
                <input type="number" name="lesson_order" class="form-control-custom" required value="<?= count($lessons)+1 ?>">
            </div>
            
            <div class="col-12">
                <label class="form-label">Content (HTML supported)</label>
                <textarea name="content" class="form-control-custom" rows="6"></textarea>
            </div>
            
            <div class="col-md-6">
                <label class="form-label">PDF Resource (Optional)</label>
                <input type="file" name="pdf_resource" class="form-control-custom bg-white" accept="application/pdf">
            </div>
            <div class="col-md-6">
                <label class="form-label">Video Upload (Optional)</label>
                <input type="file" name="video_resource" class="form-control-custom bg-white" accept="video/mp4,video/webm,video/ogg">
            </div>
            
            <div class="col-12 pt-3 border-top">
                <button type="submit" class="btn btn-primary">Create Lesson</button>
            </div>
        </form>
    </div>
</div>

<h4 class="fw-bold mb-3 fs-5 mt-5">Existing Lessons</h4>
<div class="panel">
    <div class="list-group list-group-flush rounded border-0">
        <?php foreach($lessons as $l): ?>
        <div class="list-group-item py-3 border-bottom border-light">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <strong class="text-dark"><?= sanitize($l['lesson_order']) ?>. <?= sanitize($l['title']) ?></strong>
                    <?php if($l['pdf_resource']): ?>
                        <span class="status-badge badge-secondary ms-2"><i class="bi bi-file-pdf"></i> PDF</span>
                    <?php endif; ?>
                    <?php if(!empty($l['video_resource'])): ?>
                        <span class="status-badge badge-primary ms-2"><i class="bi bi-play-btn"></i> Video</span>
                    <?php endif; ?>
                </div>
                <form action="<?= url('/instructor/lessons/delete') ?>" method="POST" class="m-0" onsubmit="return confirm('Delete this lesson?');">
                    <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                    <input type="hidden" name="id" value="<?= sanitize($l['id']) ?>">
                    <input type="hidden" name="module_id" value="<?= sanitize($module['id']) ?>">
                    <button type="submit" class="btn btn-outline btn-sm px-2 text-danger border-0"><i class="bi bi-trash"></i></button>
                </form>
            </div>
            
            <?php if(!empty($l['video_resource'])): ?>
                <details class="mt-3">
                    <summary class="btn btn-sm btn-outline fw-medium" style="cursor: pointer; display: inline-flex; align-items: center;"><i class="bi bi-play-circle me-2"></i> Preview Uploaded Video</summary>
                    <div class="mt-3 bg-dark rounded overflow-hidden shadow-sm" style="border: 1px solid var(--border-color);">
                        <video class="w-100 d-block" controls style="max-height: 400px; outline: none; background: #000;">
                            <source src="<?= url('/uploads/' . $l['video_resource']) ?>" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                </details>
            <?php endif; ?>
            
            <?php if(!empty($l['pdf_resource'])): ?>
                <details class="mt-3">
                    <summary class="btn btn-sm btn-outline fw-medium" style="cursor: pointer; display: inline-flex; align-items: center;"><i class="bi bi-file-pdf me-2"></i> Preview Uploaded PDF</summary>
                    <div class="mt-3 bg-white rounded overflow-hidden shadow-sm" style="border: 1px solid var(--border-color); height: 500px;">
                        <iframe src="<?= url('/uploads/' . $l['pdf_resource']) ?>" width="100%" height="100%" style="border: none;">
                            This browser does not support PDFs. Please download the PDF to view it.
                        </iframe>
                    </div>
                </details>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
        <?php if(empty($lessons)): ?>
            <div class="list-group-item text-muted text-center py-5 border-0">No lessons added yet.</div>
        <?php endif; ?>
    </div>
</div>
<?php require 'app/views/layouts/footer.php'; ?>
