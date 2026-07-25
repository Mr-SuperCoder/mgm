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

.table-responsive{
    overflow-x:auto;
}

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

.search-box{
    max-width:300px;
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
        <h3 class="mb-1">Categories</h3>
        <p class="text-muted mb-0">Manage spare parts categories.</p>
    </div>

    <div class="d-flex gap-2 flex-wrap">

        <!-- DOWNLOAD PDF (DYNAMIC SEARCH SUPPORT) -->
        <a href="<?= site_url('inventory/categories/export') ?>"
           id="downloadBtn"
           class="btn btn-download">
            <i class="fas fa-download me-2"></i>
            Download PDF
        </a>

        <!-- ADD CATEGORY -->
        <button class="btn btn-add" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
            <i class="fas fa-plus me-2"></i>
            Add Category
        </button>

    </div>

</div>

<!-- CARD -->
<div class="inventory-card">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">

        <h5 class="mb-0">Category List</h5>

        <input type="text"
               id="searchInput"
               class="form-control search-box"
               placeholder="Search category...">

    </div>

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Category Name</th>
                    <th>Description</th>
                    <th width="160">Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php if (!empty($categories)): ?>
                    <?php foreach ($categories as $cat): ?>
                        <tr class="category-row">

                            <td><?= esc($cat['id']) ?></td>

                            <td class="cat-name"><?= esc($cat['name']) ?></td>

                            <td class="cat-desc"><?= esc($cat['description']) ?></td>

                            <td>

                                <button class="btn btn-sm btn-primary"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editModal<?= $cat['id'] ?>">
                                    <i class="fas fa-edit"></i>
                                </button>

                                <a href="<?= site_url('inventory/categories/delete/' . $cat['id']) ?>"
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Delete this category?')">
                                    <i class="fas fa-trash"></i>
                                </a>

                            </td>

                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="text-center text-muted">No categories found</td>
                    </tr>
                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<!-- ================= ADD MODAL ================= -->
<div class="modal fade" id="addCategoryModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <form method="post" action="<?= site_url('inventory/categories/store') ?>" class="modal-content">

        <div class="modal-header">
            <h5 class="modal-title">Add Category</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">

            <div class="mb-3">
                <label>Category Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Description</label>
                <input type="text" name="description" class="form-control">
            </div>

        </div>

        <div class="modal-footer">
            <button class="btn btn-primary w-100">Save Category</button>
        </div>

    </form>
  </div>
</div>

<!-- ================= EDIT MODALS ================= -->
<?php foreach ($categories as $cat): ?>
<div class="modal fade" id="editModal<?= $cat['id'] ?>" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <form method="post"
          action="<?= site_url('inventory/categories/update/' . $cat['id']) ?>"
          class="modal-content">

        <div class="modal-header">
            <h5 class="modal-title">Edit Category</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">

            <div class="mb-3">
                <label>Category Name</label>
                <input type="text"
                       name="name"
                       value="<?= esc($cat['name']) ?>"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label>Description</label>
                <input type="text"
                       name="description"
                       value="<?= esc($cat['description']) ?>"
                       class="form-control">
            </div>

        </div>

        <div class="modal-footer">
            <button class="btn btn-primary w-100">Update Category</button>
        </div>

    </form>
  </div>
</div>
<?php endforeach; ?>

<!-- ================= LIVE SEARCH + DOWNLOAD FILTER ================= -->
<script>
document.getElementById('searchInput').addEventListener('keyup', function () {

    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll('.category-row');

    // LIVE TABLE FILTER
    rows.forEach(row => {
        let name = row.querySelector('.cat-name').innerText.toLowerCase();
        let desc = row.querySelector('.cat-desc').innerText.toLowerCase();

        row.style.display = (name.includes(filter) || desc.includes(filter)) ? '' : 'none';
    });

    // 🔥 UPDATE DOWNLOAD LINK WITH SEARCH VALUE
    document.getElementById('downloadBtn').href =
        "<?= site_url('inventory/categories/export') ?>?q=" + encodeURIComponent(filter);

});
</script>

<?= $this->include('layout/footer'); ?>