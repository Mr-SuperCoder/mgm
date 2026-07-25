<?= $this->include('layout/header'); ?>

<?php if(session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= session()->getFlashdata('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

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

.table-responsive{ overflow-x:auto; }

.btn-add{
    background:#2563eb;
    border:none;
    color:#fff;
}

.btn-add:hover{
    background:#1d4ed8;
    color:#fff;
}

.btn-download{
    background:#16a34a;
    border:none;
    color:#fff;
}

.btn-download:hover{
    background:#15803d;
    color:#fff;
}

/* =========================
   MODAL FIX
========================= */

.modal {
    z-index: 9999;
}


.modal-dialog {
    max-width: 950px;
    width: 95%;
    margin: 30px auto;
}


.modal-content {
    max-height: calc(100vh - 60px);
}


.modal-body {
    overflow-y: auto;
    max-height: calc(100vh - 220px);
}


/* Keep item table inside modal */

#itemsTable {
    min-width: 850px;
}


.table-responsive {
    overflow-x:auto;
}



/* Mobile */

@media(max-width:768px){

    .modal-dialog {
        width:95%;
        margin:15px auto;
    }

}
</style>

<!-- HEADER -->
<div class="page-header">

    <div>
        <h3 class="mb-1">Spare Parts Inventory</h3>
        <p class="text-muted mb-0">Manage all spare parts in stock.</p>
    </div>

    <div class="d-flex gap-2 flex-wrap">

        <a href="<?= site_url('inventory/parts/export') ?>"
   id="exportBtn"
   class="btn btn-download">
    <i class="fas fa-file-pdf"></i>
    Download PDF
</a>

        <button class="btn btn-add" data-bs-toggle="modal" data-bs-target="#addPartModal">
            Add New Purchase
        </button>

    </div>

</div>

<!-- CARD -->
<div class="inventory-card">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">

        <h5 class="mb-0">Parts List</h5>

        <input type="text"
               id="searchInput"
               class="form-control search-box"
               placeholder="Search spare part...">

    </div>

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Item</th>
                    <th>Category</th>
                    <th>Supplier</th>
                    <th>Purchase Date</th>
                    <th>Qty</th>
                    <th>Cost Price</th>
                    <th>Selling Price</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

            <?php if (!empty($parts)): ?>
                <?php foreach ($parts as $part): ?>
                    <tr class="part-row">

                        <td><?= esc($part['id']) ?></td>

                        <td class="part-name">
                            <?= esc($part['item_name'] ?? 'N/A') ?>
                        </td>

                        <td><?= esc($part['category_name'] ?? 'N/A') ?></td>

                        <td class="supplier-name">
                            <?= esc($part['supplier_name'] ?? 'N/A') ?>
                        </td>

                        <td>
                            <?= esc($part['created_at'] ?? date('Y-m-d')) ?>
                        </td>

                        <td><?= esc($part['qty']) ?></td>

                        <td>TSh. <?= esc($part['cost_price']) ?></td>

                        <td>TSh. <?= esc($part['selling_price']) ?></td>

                        <td>
                            <a href="<?= site_url('inventory/parts/edit/'.$part['id']) ?>"
                            class="btn btn-sm btn-primary">
                                <i class="fas fa-edit"></i>
                            </a>

                            <a href="<?= site_url('inventory/parts/delete/'.$part['id']) ?>"
                            class="btn btn-sm btn-danger"
                            onclick="return confirm('Delete this record?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>

                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="9" class="text-center text-muted">
                        No parts found
                    </td>
                </tr>
            <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<!-- ================= MODAL ================= -->
<div class="modal fade" id="addPartModal" tabindex="-1">
<div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">

<form method="post" action="<?= site_url('inventory/parts/store') ?>" class="modal-content">

    <div class="modal-header">
        <h5 class="modal-title">New Purchase (Multiple Items)</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
    </div>

    <div class="modal-body">

        <!-- SUPPLIER + DATE SAME ROW -->
        <div class="row mb-3">

            <div class="col-md-6">
                <label>Supplier</label>
                <select name="supplier_id" class="form-control" required>
                    <option value="">-- Select Supplier --</option>
                    <?php foreach($suppliers as $s): ?>
                        <option value="<?= $s['id'] ?>"><?= esc($s['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-6">
                <label>Purchase Date</label>
                <input type="date"
                       name="created_at"
                       class="form-control"
                       value="<?= date('Y-m-d') ?>">
            </div>

        </div>

        <hr>

        <div class="table-responsive">

<table class="table table-bordered" id="itemsTable">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Category</th>
                    <th>Qty</th>
                    <th>Cost</th>
                    <th>Selling</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>
                        <select name="items[0][item_id]" class="form-control" required>
                            <option value="">Select Item</option>
                            <?php foreach($items as $item): ?>
                                <option value="<?= $item['id'] ?>">
                                    <?= esc($item['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </td>

                    <td>
                        <select name="items[0][category_id]" class="form-control">
                            <?php foreach($categories as $c): ?>
                                <option value="<?= $c['id'] ?>"><?= esc($c['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </td>

                    <td><input type="number" name="items[0][qty]" class="form-control" required></td>
                    <td><input type="number" step="0.01" name="items[0][cost_price]" class="form-control" required></td>
                    <td><input type="number" step="0.01" name="items[0][selling_price]" class="form-control" required></td>

                    <td>
                        <button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)">X</button>
                    </td>
                </tr>
            </tbody>
        </table>

</div>

        <button type="button" class="btn btn-secondary btn-sm" onclick="addRow()">
            + Add Another Item
        </button>

    </div>

    <div class="modal-footer">
        <button class="btn btn-primary w-100">Save Purchase</button>
    </div>

</form>

</div>
</div>

<script>
let rowIndex = 1;

function addRow(){
    let table = document.querySelector("#itemsTable tbody");

    let row = `
    <tr>
        <td>
            <select name="items[${rowIndex}][item_id]" class="form-control" required>
                <option value="">Select Item</option>
                <?php foreach($items as $item): ?>
                    <option value="<?= $item['id'] ?>"><?= esc($item['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </td>

        <td>
            <select name="items[${rowIndex}][category_id]" class="form-control">
                <?php foreach($categories as $c): ?>
                    <option value="<?= $c['id'] ?>"><?= esc($c['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </td>

        <td><input type="number" name="items[${rowIndex}][qty]" class="form-control" required></td>
        <td><input type="number" step="0.01" name="items[${rowIndex}][cost_price]" class="form-control" required></td>
        <td><input type="number" step="0.01" name="items[${rowIndex}][selling_price]" class="form-control" required></td>

        <td><button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)">X</button></td>
    </tr>`;

    table.insertAdjacentHTML("beforeend", row);
    rowIndex++;
}

function removeRow(btn){
    btn.closest("tr").remove();
}

/* FIXED SEARCH */
document.getElementById('searchInput')
.addEventListener('input', function () {

    let value = this.value.toLowerCase().trim();


    document.querySelectorAll('.part-row')
    .forEach(row => {

        let rowText = row.innerText.toLowerCase();


        if(rowText.includes(value)){

            row.style.display = '';

        }else{

            row.style.display = 'none';

        }

    });


    // send search value to controller
    document.getElementById('exportBtn').href =
        "<?= site_url('inventory/parts/export') ?>?search="
        + encodeURIComponent(value);


});
</script>

<?= $this->include('layout/footer'); ?>