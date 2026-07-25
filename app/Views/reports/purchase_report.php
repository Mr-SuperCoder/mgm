<?= $this->include('layout/header'); ?>

<div class="container mt-4">

    <h4>Purchase Report</h4>

    <!-- FILTERS -->
    <form method="GET" class="row g-2 mb-3">

        <div class="col-md-3">
            <input type="date" name="from" class="form-control">
        </div>

        <div class="col-md-3">
            <input type="date" name="to" class="form-control">
        </div>

        <div class="col-md-3">
            <select name="supplier" class="form-control">
                <option value="">All Suppliers</option>
                <?php foreach($suppliers as $s): ?>
                    <option value="<?= $s['id'] ?>"><?= $s['name'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-3">
            <select name="status" class="form-control">
                <option value="">All Status</option>
                <option value="Pending">Pending</option>
                <option value="Received">Received</option>
                <option value="Cancelled">Cancelled</option>
            </select>
        </div>

        <div class="col-md-12">
            <button class="btn btn-primary btn-sm">Filter</button>
        </div>

    </form>

    <!-- TABLE -->
    <table class="table table-bordered table-sm">
        <thead class="table-dark">
            <tr>
                <th>PO Number</th>
                <th>Supplier</th>
                <th>Date</th>
                <th>Status</th>
                <th>Total Items</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach($reports as $r): ?>
                <tr>
                    <td><?= esc($r['po_number']) ?></td>
                    <td><?= esc($r['supplier_name']) ?></td>
                    <td><?= esc($r['order_date']) ?></td>
                    <td><?= esc($r['status']) ?></td>
                    <td><?= esc($r['total_items']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</div>

<?= $this->include('layout/footer'); ?>