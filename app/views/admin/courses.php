<?php require 'app/views/layouts/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-bold fs-4 m-0">Course Management</h1>
</div>

<div class="panel">
    <div class="table-wrapper">
        <table class="table-custom">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Instructor</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($courses as $c): ?>
                <tr>
                    <td class="fw-medium text-dark"><?= sanitize($c['title']) ?></td>
                    <td class="text-muted"><i class="bi bi-person me-1"></i><?= sanitize($c['instructor_name']) ?></td>
                    <td><span class="status-badge badge-secondary"><?= sanitize($c['category_name'] ?? 'Uncategorized') ?></span></td>
                    <td>
                        <span class="status-badge <?= $c['status'] === 'Published' ? 'badge-success' : 'badge-warning' ?>">
                            <?= sanitize($c['status']) ?>
                        </span>
                    </td>
                    <td class="text-end">
                        <form action="<?= url('/admin/courses/delete') ?>" method="POST" class="d-inline" onsubmit="return confirm('Delete this course?');">
                            <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                            <input type="hidden" name="id" value="<?= sanitize($c['id']) ?>">
                            <button type="submit" class="btn btn-outline btn-sm px-2 py-1"><i class="bi bi-trash text-danger"></i></button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($courses)): ?>
                    <tr><td colspan="5" class="text-center py-4 text-muted">No courses found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require 'app/views/layouts/footer.php'; ?>
