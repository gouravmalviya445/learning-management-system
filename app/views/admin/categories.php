<?php require 'app/views/layouts/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-bold fs-4 m-0">Course Categories</h1>
</div>

<div class="panel">
    <div class="panel-header">
        <h2 class="panel-title">Add New Category</h2>
    </div>
    <div class="panel-body">
        <form action="<?= url('/admin/categories/create') ?>" method="POST" class="row g-2 align-items-center">
            <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
            <div class="col-md-9">
                <input type="text" name="name" class="form-control-custom" placeholder="Category Name" required>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">Add Category</button>
            </div>
        </form>
    </div>
</div>

<div class="panel">
    <div class="table-wrapper">
        <table class="table-custom">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Created At</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($categories as $c): ?>
                <tr>
                    <td class="text-muted">#<?= sanitize($c['id']) ?></td>
                    <td class="fw-medium text-dark"><?= sanitize($c['name']) ?></td>
                    <td class="text-muted"><?= sanitize($c['created_at']) ?></td>
                    <td class="text-end">
                        <form action="<?= url('/admin/categories/delete') ?>" method="POST" class="d-inline" onsubmit="return confirm('Delete this category?');">
                            <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                            <input type="hidden" name="id" value="<?= sanitize($c['id']) ?>">
                            <button type="submit" class="btn btn-outline btn-sm px-2 py-1"><i class="bi bi-trash text-danger"></i></button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($categories)): ?>
                    <tr><td colspan="4" class="text-center py-4 text-muted">No categories found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require 'app/views/layouts/footer.php'; ?>
