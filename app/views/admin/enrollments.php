<?php require 'app/views/layouts/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-bold fs-4 m-0">Enrollments Overview</h1>
</div>

<div class="panel">
    <div class="table-wrapper">
        <table class="table-custom">
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Course</th>
                    <th>Enrolled At</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($enrollments as $e): ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="user-avatar" style="width: 28px; height: 28px; font-size: 0.75rem; margin-right: 12px;">
                                <?= strtoupper(substr($e['student_name'], 0, 1)) ?>
                            </div>
                            <span class="fw-medium text-dark"><?= sanitize($e['student_name']) ?></span>
                        </div>
                    </td>
                    <td><i class="bi bi-book text-muted me-2"></i><?= sanitize($e['course_title']) ?></td>
                    <td class="text-muted"><?= date('M j, Y H:i', strtotime($e['enrolled_at'])) ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($enrollments)): ?>
                    <tr><td colspan="3" class="text-center py-4 text-muted">No enrollments found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require 'app/views/layouts/footer.php'; ?>
