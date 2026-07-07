<?php require 'app/views/layouts/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-bold fs-4 m-0">User Management</h1>
</div>

<div class="panel">
    <div class="panel-header">
        <h2 class="panel-title">Add New User</h2>
    </div>
    <div class="panel-body">
        <form action="<?= url('/admin/users/create') ?>" method="POST" class="row g-3 align-items-end">
            <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
            <div class="col-md-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control-custom" placeholder="Name" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control-custom" placeholder="Email" required>
            </div>
            <div class="col-md-2">
                <label class="form-label">Role</label>
                <select name="role" class="form-control-custom" required>
                    <option value="Student">Student</option>
                    <option value="Instructor">Instructor</option>
                    <option value="Admin">Admin</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control-custom" placeholder="Password" required>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Add User</button>
            </div>
        </form>
    </div>
</div>

<div class="panel">
    <div class="panel-header">
        <h2 class="panel-title">All Users</h2>
    </div>
    <div class="table-wrapper">
        <table class="table-custom">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Joined</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($users as $u): ?>
                <tr>
                    <td><div class="fw-medium text-dark"><?= sanitize($u['name']) ?></div></td>
                    <td class="text-muted"><?= sanitize($u['email']) ?></td>
                    <td>
                        <?php
                        $bgs = ['Admin' => 'badge-warning', 'Instructor' => 'badge-primary', 'Student' => 'badge-success'];
                        ?>
                        <span class="status-badge <?= $bgs[$u['role']] ?>"><?= $u['role'] ?></span>
                    </td>
                    <td class="text-muted"><?= date('M j, Y', strtotime($u['created_at'])) ?></td>
                    <td class="text-end">
                        <?php if($u['id'] != $_SESSION['user_id']): ?>
                        <form action="<?= url('/admin/users/delete') ?>" method="POST" class="d-inline" onsubmit="return confirm('Delete this user?');">
                            <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                            <input type="hidden" name="id" value="<?= sanitize($u['id']) ?>">
                            <button type="submit" class="btn btn-outline btn-sm px-2 py-1"><i class="bi bi-trash text-danger"></i></button>
                        </form>
                        <?php else: ?>
                            <span class="status-badge badge-secondary">You</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require 'app/views/layouts/footer.php'; ?>
