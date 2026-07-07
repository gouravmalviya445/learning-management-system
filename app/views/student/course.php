<?php require 'app/views/layouts/header.php'; ?>
<div class="breadcrumb-custom">
    <a href="<?= url('/student/courses') ?>">Explore Courses</a>
    <span class="breadcrumb-separator">/</span>
    <span class="breadcrumb-current"><?= sanitize($course['title']) ?></span>
</div>

<div class="lesson-layout">
    <div class="lesson-sidebar">
        <div class="panel border-0 shadow-sm sticky-top" style="top: 80px;">
            <img src="<?= url('/uploads/' . $course['thumbnail']) ?>" class="w-100" style="height: 200px; object-fit: cover; border-radius: var(--radius-lg) var(--radius-lg) 0 0;" alt="Thumbnail">
            <div class="panel-body">
                <h4 class="fw-bold mb-2 fs-5 text-dark"><?= sanitize($course['title']) ?></h4>
                <div class="course-instructor mb-4"><i class="bi bi-person"></i> <?= sanitize($course['instructor_name'] ?? 'Instructor') ?></div>
                
                <?php if($is_enrolled): ?>
                    <div class="d-grid mb-4">
                        <button class="btn btn-outline" disabled><i class="bi bi-check-circle-fill text-success me-2"></i> You are Enrolled</button>
                    </div>
                    <?php
                        $progress_percent = $total_lessons > 0 ? round((count($completed_lessons) / $total_lessons) * 100) : 0;
                    ?>
                    <div class="course-progress">
                        <div class="d-flex justify-content-between small text-dark mb-1 fw-medium">
                            <span>Course Progress</span>
                            <span class="text-primary"><?= $progress_percent ?>%</span>
                        </div>
                        <div class="progress-bar-bg mb-2">
                            <div class="progress-bar-fill" style="width: <?= $progress_percent ?>%"></div>
                        </div>
                        <div class="text-center small text-secondary">
                            <?= count($completed_lessons) ?> of <?= $total_lessons ?> lessons completed
                        </div>
                    </div>
                <?php else: ?>
                    <form action="<?= url('/student/course?id=' . $course['id']) ?>" method="POST" class="d-grid">
                        <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                        <button type="submit" name="enroll" class="btn btn-primary"><i class="bi bi-box-arrow-in-right me-2"></i> Enroll Now</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="lesson-main">
        <div class="panel border-0 shadow-sm">
            <div class="panel-body">
                <h2 class="fw-bold fs-3 text-dark mb-3">About this course</h2>
                <p class="text-secondary" style="line-height: 1.7; font-size: 1rem;"><?= sanitize($course['description']) ?></p>
            </div>
        </div>

        <?php if(!$is_enrolled): ?>
            <div class="alert-custom alert-warning-custom shadow-sm border-0"><i class="bi bi-lock-fill"></i> You must enroll to access the lessons.</div>
        <?php endif; ?>
        
        <div class="mt-4">
            <h3 class="fw-bold fs-4 mb-4">Course Content</h3>
            <?php foreach($modules_with_lessons as $mod): ?>
            <div class="panel mb-4 shadow-sm">
                <div class="panel-header bg-white">
                    <h5 class="panel-title text-dark">Module <?= sanitize($mod['module_order']) ?>: <?= sanitize($mod['title']) ?></h5>
                </div>
                <div class="list-group list-group-flush border-0">
                    <?php foreach($mod['lessons'] as $l): ?>
                        <?php 
                            $completed = in_array($l['id'], $completed_lessons); 
                            $link = $is_enrolled ? url('/student/lesson?id=' . $l['id']) : '#';
                        ?>
                        <a href="<?= $link ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center px-4 py-3 border-bottom border-light <?= $is_enrolled ? '' : 'bg-light text-muted opacity-75' ?>" <?= !$is_enrolled ? 'style="pointer-events: none;"' : '' ?>>
                            <div class="d-flex align-items-center gap-3">
                                <?php if($completed): ?>
                                    <i class="bi bi-check-circle-fill text-success fs-5"></i>
                                <?php else: ?>
                                    <i class="bi bi-play-circle text-primary fs-5"></i>
                                <?php endif; ?>
                                <span class="fw-medium text-dark"><?= sanitize($l['lesson_order']) ?>. <?= sanitize($l['title']) ?></span>
                            </div>
                            <div class="d-flex gap-2">
                                <?php if($l['video_resource']): ?><span class="status-badge badge-primary fw-normal"><i class="bi bi-camera-video me-1"></i> Video</span><?php endif; ?>
                                <?php if($l['pdf_resource']): ?><span class="status-badge badge-secondary fw-normal"><i class="bi bi-file-earmark-pdf me-1"></i> PDF</span><?php endif; ?>
                            </div>
                        </a>
                    <?php endforeach; ?>
                    <?php if(empty($mod['lessons'])): ?>
                        <div class="px-4 py-4 text-muted text-center">No lessons in this module.</div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
            <?php if(empty($modules_with_lessons)): ?>
                <div class="panel text-center text-muted shadow-sm py-5">
                    <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                    No modules published yet.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php require 'app/views/layouts/footer.php'; ?>
