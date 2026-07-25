<?= $this->include('layout/header'); ?>

<div class="container-fluid mt-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="fw-bold">Edit Customer</h3>
            <p class="text-muted mb-0">Update customer information</p>
        </div>

        <a href="<?= site_url('sales/customers') ?>" class="btn btn-secondary">
            ← Back
        </a>

    </div>

    <!-- FORM CARD -->
    <div class="card shadow-sm">

        <div class="card-body">

            <form method="POST" action="<?= site_url('sales/customers/update/' . $customer['id']) ?>">

                <div class="row g-3">

                    <!-- NAME -->
                    <div class="col-md-6">
                        <label class="form-label">Name</label>
                        <input type="text"
                               name="name"
                               value="<?= esc($customer['name'] ?? '') ?>"
                               class="form-control">
                    </div>

                    <!-- PHONE -->
                    <div class="col-md-6">
                        <label class="form-label">Phone</label>
                        <input type="text"
                               name="phone"
                               value="<?= esc($customer['phone'] ?? '') ?>"
                               class="form-control">
                    </div>

                    <!-- EMAIL -->
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email"
                               name="email"
                               value="<?= esc($customer['email'] ?? '') ?>"
                               class="form-control">
                    </div>

                    <!-- TIN -->
                    <div class="col-md-6">
                        <label class="form-label">TIN Number</label>
                        <input type="text"
                               name="tin_number"
                               value="<?= esc($customer['tin_number'] ?? '') ?>"
                               class="form-control">
                    </div>

                    <!-- VRN -->
                    <div class="col-md-6">
                        <label class="form-label">VRN</label>
                        <input type="text"
                               name="vrn"
                               value="<?= esc($customer['vrn'] ?? '') ?>"
                               class="form-control">
                    </div>

                    <!-- ADDRESS -->
                    <div class="col-md-12">
                        <label class="form-label">Address</label>
                        <textarea name="address"
                                  class="form-control"
                                  rows="3"><?= esc($customer['address'] ?? '') ?></textarea>
                    </div>

                </div>

                <!-- BUTTONS -->
                <div class="mt-4 d-flex justify-content-end gap-2">

                    <a href="<?= site_url('sales/customers') ?>" class="btn btn-light border">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Update Customer
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<?= $this->include('layout/footer'); ?>