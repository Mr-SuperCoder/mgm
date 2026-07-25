<?= $this->include('layout/header'); ?>

<style>
.edit-card {
    max-width: 500px;
    margin: 30px auto;
    background: #fff;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
}

.edit-card h4 {
    text-align: center;
    margin-bottom: 20px;
}

.form-label {
    font-size: 14px;
    margin-bottom: 4px;
}

.form-control {
    font-size: 14px;
    padding: 8px;
}
</style>

<div class="edit-card">

    <h4>Edit Part</h4>

    <form method="post" action="<?= site_url('inventory/parts/update/'.$part['id']) ?>">

        <div class="mb-2">
            <label class="form-label">Item</label>
            <select name="item_id" class="form-control form-control-sm">
                <?php foreach($items as $item): ?>
                    <option value="<?= $item['id'] ?>"
                        <?= $item['id'] == $part['item_id'] ? 'selected' : '' ?>>
                        <?= esc($item['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-2">
            <label class="form-label">Category</label>
            <select name="category_id" class="form-control form-control-sm">
                <?php foreach($categories as $c): ?>
                    <option value="<?= $c['id'] ?>"
                        <?= $c['id'] == $part['category_id'] ? 'selected' : '' ?>>
                        <?= esc($c['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-2">
            <label class="form-label">Supplier</label>
            <select name="supplier_id" class="form-control form-control-sm">
                <?php foreach($suppliers as $s): ?>
                    <option value="<?= $s['id'] ?>"
                        <?= $s['id'] == $part['supplier_id'] ? 'selected' : '' ?>>
                        <?= esc($s['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-2">
            <label class="form-label">Qty</label>
            <input type="number" name="qty" class="form-control form-control-sm"
                   value="<?= esc($part['qty']) ?>">
        </div>

        <div class="mb-2">
            <label class="form-label">Cost Price</label>
            <input type="number" step="0.01" name="cost_price" class="form-control form-control-sm"
                   value="<?= esc($part['cost_price']) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Selling Price</label>
            <input type="number" step="0.01" name="selling_price" class="form-control form-control-sm"
                   value="<?= esc($part['selling_price']) ?>">
        </div>

        <button class="btn btn-success w-100 btn-sm">
            Update Part
        </button>

    </form>

</div>

<?= $this->include('layout/footer'); ?>