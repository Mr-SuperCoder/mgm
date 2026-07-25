<?= $this->include('layout/header'); ?>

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

<div class="page-header">
    <div>
        <h3>Items</h3>
        <p class="text-muted">Simple item list</p>
    </div>

    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addItem">
        Add Item
    </button>
</div>

<div class="card-box">

<table class="table table-hover">
    <thead>
        <tr>
            <th>ID</th>
            <th>Item Name</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach($items as $item): ?>
        <tr>
            <td><?= esc($item['id']) ?></td>
            <td><?= esc($item['name']) ?></td>
            <td>
                <a href="<?= site_url('inventory/items/delete/'.$item['id']) ?>"
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Delete this item?')">
                    Delete
                </a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</div>

<!-- ADD MODAL -->
<div class="modal fade" id="addItem">
<div class="modal-dialog modal-md">

<form method="post" action="<?= site_url('inventory/items/store') ?>" class="modal-content">

<div class="modal-header">
    <h5>Add Item</h5>
    <button class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">
    <div class="mb-3">
        <label>Item Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>
</div>

<div class="modal-footer">
    <button class="btn btn-primary w-100">Save</button>
</div>

</form>

</div>
</div>

<?= $this->include('layout/footer'); ?>