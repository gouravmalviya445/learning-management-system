<?php require 'app/views/layouts/header.php'; ?>
<div class="breadcrumb-custom">
    <a href="<?= url('/student/dashboard') ?>">Dashboard</a>
    <span class="breadcrumb-separator">/</span>
    <a href="<?= url('/student/course?id=' . $lesson['course_id']) ?>">Course</a>
    <span class="breadcrumb-separator">/</span>
    <span class="breadcrumb-current"><?= sanitize($lesson['title']) ?></span>
</div>

<div class="panel border-0 shadow-sm mt-3">
    <div class="panel-header bg-white d-flex justify-content-between align-items-center border-0 px-5 pt-5 pb-0">
        <h1 class="fw-bold fs-2 m-0 text-dark"><?= sanitize($lesson['title']) ?></h1>
        <?php if($is_completed): ?>
            <span class="status-badge badge-success px-3 py-2 fs-6"><i class="bi bi-check2-all me-1"></i> Completed</span>
        <?php endif; ?>
    </div>
    
    <div class="panel-body px-5 pb-5 pt-4">
        <?php if(!empty($lesson['video_resource'])): ?>
        <div class="mb-5 bg-dark rounded overflow-hidden shadow-sm" style="border: 1px solid var(--border-color);">
            <video class="w-100 d-block" controls style="max-height: 700px; outline: none;">
                <source src="<?= url('/uploads/' . $lesson['video_resource']) ?>" type="video/mp4">
                Your browser does not support the video tag.
            </video>
        </div>
        <?php endif; ?>

        <div class="lesson-content text-dark" style="line-height: 1.8; font-size: 1.1rem;">
            <?= $lesson['content'] ?> <!-- Raw HTML as per requirements -->
        </div>
        
        <?php if($lesson['pdf_resource']): ?>
        <div class="panel bg-surface mt-5 border shadow-sm mb-0">
            <div class="panel-body d-flex justify-content-between align-items-center p-4 border-bottom">
                <div class="d-flex align-items-center gap-3">
                    <div style="width: 48px; height: 48px; background: #FEE2E2; color: #DC2626; display: flex; align-items: center; justify-content: center; border-radius: var(--radius-md);">
                        <i class="bi bi-file-earmark-pdf-fill fs-3"></i>
                    </div>
                    <div>
                        <div class="fw-bold text-dark">Attached Resource File</div>
                        <div class="text-secondary small">View or download this document</div>
                    </div>
                </div>
                <a href="<?= url('/uploads/' . $lesson['pdf_resource']) ?>" target="_blank" class="btn btn-outline fw-medium"><i class="bi bi-download me-2"></i> Download PDF</a>
            </div>
            <div class="p-4 bg-white rounded-bottom">
                <div class="rounded overflow-hidden border" style="height: 600px; background-color: #E2E8F0;">
                    <iframe src="<?= url('/uploads/' . $lesson['pdf_resource']) ?>" width="100%" height="100%" style="border: none;">
                        This browser does not support PDFs. Please download the PDF to view it.
                    </iframe>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
        <hr class="my-5" style="border-top-color: var(--border-color);">
        
        <div class="d-flex justify-content-between align-items-center">
            <a href="<?= url('/student/course?id=' . $lesson['course_id']) ?>" class="btn btn-outline fw-medium"><i class="bi bi-arrow-left me-2"></i> Back to Course Overview</a>
            
            <?php if(!$is_completed): ?>
            <form action="<?= url('/student/lesson/complete') ?>" method="POST" class="m-0">
                <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                <input type="hidden" name="lesson_id" value="<?= sanitize($lesson['id']) ?>">
                <input type="hidden" name="course_id" value="<?= sanitize($lesson['course_id']) ?>">
                <button type="submit" class="btn btn-primary px-4 fw-medium"><i class="bi bi-check-lg me-2"></i> Mark as Completed</button>
            </form>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php require 'app/views/layouts/footer.php'; ?>
