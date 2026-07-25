<?= $this->include('layout/header'); ?>

<style>
.inventory-card{
    background:#fff;
    padding:20px;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,.08);
    max-width:600px;
    margin:auto;
}
</style>

<div class="inventory-card">

    <h4 class="mb-3">Edit Supplier</h4>

    <form method="post" action="<?= site_url('inventory/suppliers/update/' . $supplier['id']) ?>">

        <div class="mb-2">
            <label>Name</label>
            <input type="text"
                   name="name"
                   class="form-control"
                   value="<?= esc($supplier['name']) ?>"
                   required>
        </div>

        <div class="mb-2">
            <label>Phone</label>
            <input type="text"
                   name="phone"
                   class="form-control"
                   value="<?= esc($supplier['phone']) ?>">
        </div>

        <div class="mb-2">
            <label>Email</label>
            <input type="email"
                   name="email"
                   class="form-control"
                   value="<?= esc($supplier['email']) ?>">
        </div>

        <div class="mb-3">
            <label>Address</label>
            <textarea name="address" class="form-control"><?= esc($supplier['address']) ?></textarea>
        </div>

        <button class="btn btn-primary w-100">
            Update Supplier
        </button>

    </form>

</div>

<?= $this->include('layout/footer'); ?>