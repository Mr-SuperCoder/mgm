<?= $this->include('layout/header'); ?>

<div class="container-fluid mt-4">

    <!-- ================= FLASH MESSAGES ================= -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- ================= HEADER ================= -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="fw-bold">Customers</h3>
            <p class="text-muted mb-0">Manage all sales customers</p>
        </div>

        <button type="button"
        class="btn btn-primary"
        data-bs-toggle="modal"
        data-bs-target="#addCustomerModal">
    <i class="fas fa-plus"></i> Add Customer
</button>

    </div>

    <!-- ================= SUMMARY CARD ================= -->
    <div class="row mb-4">

        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <small class="text-muted">Total Customers</small>
                    <h3 class="fw-bold">
                        <?= $pager->getTotal() ?>
                    </h3>
                </div>
            </div>
        </div>

    </div>

    <!-- ================= TABLE ================= -->
    <div class="card shadow-sm">

        <div class="card-body">
            <div class="row mb-3">
    <div class="col-md-4 ms-auto">
        <div class="input-group">
            <span class="input-group-text">
                <i class="fas fa-search"></i>
            </span>
            <input type="text"
                   id="customerSearch"
                   class="form-control"
                   placeholder="Search customers...">
        </div>
    </div>
</div>
            <div class="table-responsive">

                <table class="table table-hover table-bordered align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Address</th>
                            <th>TIN</th>
                            <th>VRN</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($customers)): ?>
                            <?php $i = 1; ?>
                            <?php foreach ($customers as $c): ?>

                                <tr>
                                    <td><?= $i++ ?></td>

                                    <td class="fw-semibold">
                                        <?= esc($c['name']) ?>
                                    </td>

                                    <td>
                                        <?= esc($c['phone'] ?? '-') ?>
                                    </td>

                                    <td>
                                        <?= esc($c['email'] ?? '-') ?>
                                    </td>

                                    <td>
                                        <?= esc($c['address'] ?? '-') ?>
                                    </td>

                                    <td>
                                        <?= esc($c['tin_number'] ?? '-') ?>
                                    </td>

                                    <td>
                                        <?= esc($c['vrn'] ?? '-') ?>
                                    </td>

                                    <td>
                                        <?= isset($c['created_at'])
                                            ? date('d-m-Y', strtotime($c['created_at']))
                                            : '-' ?>
                                    </td>

                                   <td>

    <a href="<?= site_url('sales/customers/edit/' . $c['id']) ?>"
       class="btn btn-sm btn-primary"
       title="Edit">
        <i class="fas fa-edit"></i>
    </a>

    <a href="<?= site_url('sales/customers/delete/' . $c['id']) ?>"
       class="btn btn-sm btn-danger"
       title="Delete"
       onclick="return confirm('Delete this customer?')">
        <i class="fas fa-trash"></i>
    </a>

</td>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="9" class="text-center text-muted">
                                    No customers found
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

            <!-- ================= PAGINATION ================= -->
            <div class="d-flex justify-content-center mt-3">
                <?= $pager->links('default', 'default_full') ?>
            </div>

        </div>

    </div>

</div>


<!-- ================= ADD CUSTOMER MODAL ================= -->
<div class="modal fade"
     id="addCustomerModal"
     tabindex="-1"
     aria-labelledby="addCustomerModalLabel"
     aria-hidden="true"
     data-bs-backdrop="true"
     data-bs-keyboard="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <form method="POST"
              action="<?= site_url('sales/customers/store') ?>"
              class="modal-content shadow-lg border-0">

            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="addCustomerModalLabel">
                    Add Customer
                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close">
                </button>
            </div>

            <div class="modal-body">

                <div class="row g-3">

                    <!-- Name -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Name <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="name"
                               class="form-control"
                               placeholder="Enter customer name"
                               required>
                    </div>

                    <!-- Phone -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Phone</label>

                        <input type="text"
                               name="phone"
                               class="form-control"
                               placeholder="Enter phone number">
                    </div>

                    <!-- Email -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Email</label>

                        <input type="email"
                               name="email"
                               class="form-control"
                               placeholder="Enter email address">
                    </div>

                    <!-- TIN -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">TIN Number</label>

                        <input type="text"
                               name="tin_number"
                               class="form-control"
                               placeholder="Enter TIN Number">
                    </div>

                    <!-- VRN -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">VRN</label>

                        <input type="text"
                               name="vrn"
                               class="form-control"
                               placeholder="Enter VRN">
                    </div>

                    <!-- Address -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Address</label>

                        <textarea name="address"
                                  class="form-control"
                                  rows="2"
                                  placeholder="Enter customer address"></textarea>
                    </div>

                </div>

            </div>

            <div class="modal-footer">
                <button type="submit" class="btn btn-primary w-100">
                    Save Customer
                </button>
            </div>

        </form>

    </div>

</div>

<style>
/* Display the modal above the header and sidebar */
.modal {
    z-index: 99999 !important;
}

.modal-backdrop {
    z-index: 99998 !important;
}

/* Keep the dialog centered on the screen */
.modal-dialog {
    max-width: 800px;
    margin: 1.75rem auto;
}

/* Ensure the modal content appears above all layout elements */
.modal-content {
    position: relative;
    z-index: 100000;
}

/* Prevent sidebar/header from overlapping the modal */
.sidebar,
.navbar,
.topbar,
.header,
.main-header,
.left-sidebar {
    z-index: 1000 !important;
}
</style>

<style>
/* Make sure the modal appears above the navbar/header */
.modal {
    z-index: 1065 !important;
}

.modal-backdrop {
    z-index: 1060 !important;
}
</style>


<script>
document.getElementById('customerSearch').addEventListener('keyup', function () {

    let value = this.value.toLowerCase();
    let rows = document.querySelectorAll('table tbody tr');

    rows.forEach(function(row) {
        row.style.display = row.innerText.toLowerCase().includes(value)
            ? ''
            : 'none';
    });

});
</script>
<?= $this->include('layout/footer'); ?>