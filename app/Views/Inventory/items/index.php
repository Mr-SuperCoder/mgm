<?= $this->include('layout/header'); ?>

<!-- Success Message -->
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
    margin-bottom:20px;
}

.card-box{
    background:#fff;
    padding:20px;
    border-radius:12px;
    box-shadow:0 5px 15px rgba(0,0,0,0.08);
}
</style>

<!-- HEADER -->
<div class="page-header">
    <div>
        <h3>Items</h3>
        <p class="text-muted">Manage inventory items</p>
    </div>

    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addItem">
        Add Item
    </button>
</div>

<!-- SEARCH -->
<div class="card-box mb-3">
    <input
        type="text"
        id="searchInput"
        class="form-control"
        style="max-width:260px;"
        placeholder="Search items..."
    >
</div>

<!-- TABLE -->
<div class="card-box">

<table class="table table-hover align-middle">
    <thead>
        <tr>
            <th width="80">ID</th>
            <th>Item Name</th>
            <th>Description</th>
            <th width="180">Actions</th>
        </tr>
    </thead>

    <tbody>

    <?php if(!empty($items)): ?>

        <?php foreach($items as $item): ?>
            <tr>
                <td><?= esc($item['id']) ?></td>

                <td class="item-name">
                    <?= esc($item['name']) ?>
                </td>

                <td class="item-desc">
                    <?= esc($item['description']) ?>
                </td>

                <td>

                    <button
    type="button"
    class="btn btn-primary btn-sm"
    data-bs-toggle="modal"
    data-bs-target="#editItem"
    onclick="editItem(
        '<?= $item['id'] ?>',
        '<?= esc($item['name']) ?>',
        '<?= esc($item['description']) ?>'
    )">
    <i class="fas fa-edit"></i>
</button>

<a href="<?= site_url('inventory/items/delete/'.$item['id']) ?>"
   class="btn btn-danger btn-sm"
   onclick="return confirm('Delete this item?')">
    <i class="fas fa-trash"></i>
</a>

                </td>
            </tr>
        <?php endforeach; ?>

    <?php else: ?>

        <tr>
            <td colspan="4" class="text-center text-muted">
                No items found.
            </td>
        </tr>

    <?php endif; ?>

    </tbody>
</table>

</div>

<!-- ADD MODAL -->
<div class="modal fade" id="addItem" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">

        <form method="post"
              action="<?= site_url('inventory/items/store') ?>"
              class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Add Item</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <div class="mb-3">
                    <label class="form-label">Item Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3"></textarea>
                </div>

            </div>

            <div class="modal-footer">
                <button type="submit" class="btn btn-primary w-100">
                    Save Item
                </button>
            </div>

        </form>

    </div>
</div>

<!-- EDIT MODAL -->
<div class="modal fade" id="editItem" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">

        <form method="post"
              id="editForm"
              class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Update Item</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <input type="hidden" id="edit_id" name="id">

                <div class="mb-3">
                    <label class="form-label">Item Name</label>
                    <input type="text" id="edit_name" name="name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea id="edit_description" name="description" class="form-control" rows="3"></textarea>
                </div>

            </div>

            <div class="modal-footer">
                <button type="submit" class="btn btn-success w-100">
                    Update Item
                </button>
            </div>

        </form>

    </div>
</div>

<!-- JS -->
<script>
function editItem(id, name, description)
{
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_name').value = name;
    document.getElementById('edit_description').value = description;

    document.getElementById('editForm').action =
        "<?= site_url('inventory/items/update') ?>/" + id;
}

/* LIVE SEARCH */
document.getElementById('searchInput').addEventListener('input', function () {

    let value = this.value.toLowerCase();
    let rows = document.querySelectorAll("tbody tr");

    rows.forEach(row => {

        let nameCell = row.querySelector(".item-name");
        let descCell = row.querySelector(".item-desc");

        if (!nameCell && !descCell) return;

        let text = (nameCell?.innerText + " " + descCell?.innerText).toLowerCase();

        if (text.includes(value)) {
            row.style.display = "";
        } else {
            row.style.display = "none";
        }

    });

});
</script>

<?= $this->include('layout/footer'); ?>