<?= $this->include('layout/header'); ?>

<div class="container-fluid mt-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3>
            <i class="fas fa-users me-2"></i>
            System Users
        </h3>

        <button class="btn btn-primary"
                data-bs-toggle="modal"
                data-bs-target="#addUserModal">

            <i class="fas fa-plus me-1"></i>
            Add User

        </button>

    </div>

    <!-- SUCCESS -->
    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= session()->getFlashdata('success') ?>
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- TABLE -->
    <div class="card shadow-sm">

        <div class="card-header bg-primary text-white">
            <strong>Registered Users</strong>
        </div>

        <div class="card-body">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th width="60">#</th>
                        <th>Name</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th width="180">Action</th>
                    </tr>
                </thead>

                <tbody>

                <?php if(!empty($users)): ?>

                    <?php foreach($users as $user): ?>

                        <tr>

                            <td><?= $user['id'] ?></td>
                            <td><?= esc($user['name']) ?></td>
                            <td><?= esc($user['username']) ?></td>

                            <td>
                                <?php if($user['role']=='admin'): ?>
                                    <span class="badge bg-danger">Admin</span>
                                <?php elseif($user['role']=='sales'): ?>
                                    <span class="badge bg-success">Sales</span>
                                <?php else: ?>
                                    <span class="badge bg-info">Storekeeper</span>
                                <?php endif; ?>
                            </td>

                            <td>

                                <button class="btn btn-warning btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editUser<?= $user['id']; ?>">
                                    <i class="fas fa-edit"></i>
                                </button>

                                <a href="<?= site_url('admin/users/delete/'.$user['id']) ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Delete this user?')">
                                    <i class="fas fa-trash"></i>
                                </a>

                            </td>

                        </tr>

                        <!-- EDIT MODAL -->
                        <div class="modal fade"
                             id="editUser<?= $user['id']; ?>"
                             tabindex="-1">

                            <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">

                                <form method="post"
                                      action="<?= site_url('admin/users/update/'.$user['id']) ?>">

                                    <?= csrf_field() ?>

                                    <div class="modal-content">

                                        <div class="modal-header bg-warning">
                                            <h5 class="modal-title">Edit User</h5>
                                            <button class="btn-close"
                                                    data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body p-4">

                                            <div class="mb-3">
                                                <label>Name</label>
                                                <input type="text"
                                                       name="name"
                                                       class="form-control"
                                                       value="<?= esc($user['name']) ?>"
                                                       required>
                                            </div>

                                            <div class="mb-3">
                                                <label>Username</label>
                                                <input type="text"
                                                       name="username"
                                                       class="form-control"
                                                       value="<?= esc($user['username']) ?>"
                                                       required>
                                            </div>

                                            <div class="mb-3">
                                                <label>Role</label>

                                                <select name="role" class="form-select">

                                                    <option value="admin"
                                                        <?= $user['role']=='admin'?'selected':'' ?>>
                                                        Admin
                                                    </option>

                                                    <option value="sales"
                                                        <?= $user['role']=='sales'?'selected':'' ?>>
                                                        Sales
                                                    </option>

                                                    <option value="storekeeper"
                                                        <?= $user['role']=='storekeeper'?'selected':'' ?>>
                                                        Storekeeper
                                                    </option>

                                                </select>

                                            </div>

                                        </div>

                                        <div class="modal-footer">

                                            <button class="btn btn-secondary"
                                                    data-bs-dismiss="modal">
                                                Cancel
                                            </button>

                                            <button class="btn btn-warning">
                                                Update User
                                            </button>

                                        </div>

                                    </div>

                                </form>

                            </div>

                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="5" class="text-center text-muted">
                            No users found.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<!-- ADD MODAL -->
<div class="modal fade"
     id="addUserModal"
     tabindex="-1">

    <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">

        <form method="post"
              action="<?= site_url('admin/users/create') ?>">

            <?= csrf_field() ?>

            <div class="modal-content">

                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Add New User</h5>
                    <button class="btn-close btn-close-white"
                            data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body p-4">

                    <div class="mb-3">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Role</label>

                        <select name="role" class="form-select">
                            <option value="admin">Admin</option>
                            <option value="sales">Sales</option>
                            <option value="storekeeper">Storekeeper</option>
                        </select>

                    </div>

                </div>

                <div class="modal-footer">

                    <button class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button class="btn btn-primary">
                        Save User
                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

<?= $this->include('layout/footer'); ?>