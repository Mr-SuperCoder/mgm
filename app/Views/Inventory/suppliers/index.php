<?= $this->include('layout/header'); ?>

<style>
.page-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
    gap:15px;
    margin-bottom:20px;
}

.inventory-card{
    background:#fff;
    padding:20px;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,.08);
}

.search-box{
    max-width:300px;
}

.btn-add{
    background:#2563eb;
    border:none;
    color:#fff;
}

.btn-add:hover{
    background:#1d4ed8;
}

.table-responsive{
    overflow-x:auto;
}

.modal{
    z-index: 2000;
}

@media(max-width:768px){
    .page-header{
        flex-direction:column;
        align-items:stretch;
    }

    .search-box{
        max-width:100%;
    }
}
</style>

<!-- SUCCESS MESSAGE -->
<?php if(session()->getFlashdata('success')): ?>
    <div class="alert alert-success">
        <?= session()->getFlashdata('success') ?>
    </div>
<?php endif; ?>

<!-- HEADER -->
<div class="page-header">

    <div>
        <h3 class="mb-1">Suppliers</h3>
        <p class="text-muted mb-0">Manage all suppliers for spare parts.</p>
    </div>

    <button class="btn btn-add" data-bs-toggle="modal" data-bs-target="#addSupplierModal">
        <i class="fas fa-plus me-2"></i>
        Add Supplier
    </button>

</div>

<!-- CARD -->
<div class="inventory-card">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">

        <h5 class="mb-0">Supplier List</h5>

        <input type="text"
               id="searchInput"
               class="form-control search-box"
               placeholder="Search supplier...">

    </div>

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Supplier Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Address</th>
                    <th width="150">Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php if (!empty($suppliers)): ?>
                    <?php foreach ($suppliers as $sup): ?>

                        <tr class="supplier-row">

                            <td><?= esc($sup['id']) ?></td>

                            <td class="sup-name"><?= esc($sup['name']) ?></td>

                            <td><?= esc($sup['phone']) ?></td>

                            <td><?= esc($sup['email']) ?></td>

                            <td><?= esc($sup['address']) ?></td>

                            <td>

                                <a href="<?= site_url('inventory/suppliers/edit/' . $sup['id']) ?>"
                                   class="btn btn-sm btn-primary">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <a href="<?= site_url('inventory/suppliers/delete/' . $sup['id']) ?>"
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Delete this supplier?')">
                                    <i class="fas fa-trash"></i>
                                </a>

                            </td>

                        </tr>

                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted">
                            No suppliers found
                        </td>
                    </tr>
                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<!-- ================= ADD SUPPLIER MODAL ================= -->
<div class="modal fade" id="addSupplierModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">

    <form method="post" action="<?= site_url('inventory/suppliers/store') ?>" class="modal-content">

        <div class="modal-header">
            <h5 class="modal-title">Add Supplier</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">

            <div class="mb-2">
                <label>Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="mb-2">
                <label>Phone</label>
                <input type="text" name="phone" class="form-control">
            </div>

            <div class="mb-2">
                <label>Email</label>
                <input type="email" name="email" class="form-control">
            </div>

            <div class="mb-2">
                <label>Address</label>
                <textarea name="address" class="form-control"></textarea>
            </div>

        </div>

        <div class="modal-footer">
            <button class="btn btn-primary w-100">Save Supplier</button>
        </div>

    </form>

  </div>
</div>

<!-- ================= LIVE SEARCH ================= -->
<script>
document.getElementById('searchInput').addEventListener('keyup', function () {

    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll('.supplier-row');

    rows.forEach(row => {

        let name = row.querySelector('.sup-name').innerText.toLowerCase();

        if (name.includes(filter)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }

    });

});
</script>

<?= $this->include('layout/footer'); ?>