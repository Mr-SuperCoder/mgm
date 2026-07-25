<?= $this->include('layout/header'); ?>

<!-- DASHBOARD CONTENT ONLY -->

<style>

/* ==============================
   GLOBAL
============================== */

body{
    background:#f4f7fc;
}



/* ==============================
   TITLE
============================== */

.dashboard-title{

    margin-bottom:25px;

}


.dashboard-title h4{

    font-size:26px;
    font-weight:800;
    color:#1e293b;
    margin:0;

}


.dashboard-title p{

    color:#64748b;
    margin-top:5px;

}



/* ==============================
   CARDS GRID
============================== */

.grid{

    display:grid;

    grid-template-columns:repeat(4,1fr);

    gap:18px;

}



/* ==============================
   CARDS
============================== */

.card-box{

    padding:22px;

    border-radius:20px;

    color:white;

    position:relative;

    overflow:hidden;

    box-shadow:
    0 8px 25px rgba(0,0,0,.12);

    transition:.3s ease;

}


.card-box:hover{

    transform:translateY(-7px);

    box-shadow:
    0 15px 35px rgba(0,0,0,.18);

}



/* COLORS */

.card-blue{

    background:
    linear-gradient(135deg,#2563eb,#60a5fa);

}


.card-green{

    background:
    linear-gradient(135deg,#059669,#34d399);

}


.card-purple{

    background:
    linear-gradient(135deg,#7c3aed,#c084fc);

}


.card-red{

    background:
    linear-gradient(135deg,#dc2626,#fb7185);

}



/* ==============================
   ICON
============================== */

.icon-circle{

    width:60px;

    height:60px;

    display:flex;

    align-items:center;

    justify-content:center;

    border-radius:50%;

    background:
    rgba(255,255,255,.2);

    font-size:26px;

    margin-bottom:15px;

    transition:.3s;

}



.card-box:hover .icon-circle{

    transform:scale(1.1);

}



.card-box h5{

    font-size:14px;

    opacity:.9;

    margin-bottom:5px;

}



.card-box h3{

    font-size:28px;

    font-weight:800;

    margin:0;

}



/* ==============================
   SALES BOX
============================== */

.table-box{

    background:white;

    border-radius:20px;

    padding:20px;

    margin-top:25px;

    box-shadow:
    0 8px 25px rgba(0,0,0,.08);

}



/* ==============================
   SALES HEADER
============================== */

.sales-header{

    display:flex;

    justify-content:space-between;

    align-items:center;

    padding-bottom:12px;

    border-bottom:1px solid #e5e7eb;

}



.sales-header h5{

    margin:0;

    font-size:18px;

    font-weight:800;

    color:#1e293b;

}



.sales-header small{

    color:#64748b;

}



/* ==============================
   TABLE
============================== */


.sales-table{

    border-collapse:separate;

    border-spacing:0 5px;

    width:100%;

}



.sales-table thead th{

    background:#eff6ff;

    color:#475569;

    border:none;

    padding:10px 14px;

    font-size:13px;

    font-weight:700;

}



.sales-table thead th:first-child{

    border-radius:10px 0 0 10px;

}



.sales-table thead th:last-child{

    border-radius:0 10px 10px 0;

}



.sales-table tbody tr{

    background:#fff;

    transition:.25s;

}



.sales-table tbody tr:hover{

    background:#f8fbff;

    transform:scale(1.005);

}



.sales-table td{

    border:none;

    padding:10px 14px;

    font-size:14px;

}



/* ==============================
   NUMBER
============================== */


.number-circle{

    width:32px;

    height:32px;

    display:inline-flex;

    align-items:center;

    justify-content:center;

    border-radius:50%;

    background:#dbeafe;

    color:#2563eb;

    font-weight:700;

}



/* ==============================
   ITEM
============================== */

.item-name{

    font-weight:700;

    color:#334155;

}


.item-name i{

    color:#2563eb;

    margin-right:6px;

}



/* ==============================
   QUANTITY
============================== */


.qty-badge{

    background:#2563eb;

    color:white;

    padding:5px 12px;

    border-radius:20px;

    font-weight:700;

    font-size:13px;

}



/* ==============================
   PRICE
============================== */

.price{

    color:#059669;

    font-weight:800;

}



/* ==============================
   CUSTOMER
============================== */


.customer{

    color:#2563eb;

    font-weight:700;

}



/* ==============================
   DATE
============================== */

.date{

    color:#64748b;

}



/* ==============================
   RESPONSIVE
============================== */


@media(max-width:992px){

    .grid{

        grid-template-columns:repeat(2,1fr);

    }

}



@media(max-width:600px){

    .grid{

        grid-template-columns:1fr;

    }


    .table-box{

        padding:15px;

    }


    .sales-table td,
    .sales-table th{

        padding:8px;

        font-size:12px;

    }

}


</style>



<!-- TITLE -->

<div class="dashboard-title">

    <h4>
        Dashboard
    </h4>

    <p>
        Manage inventory, stock and recent sales activity.
    </p>

</div>



<!-- CARDS -->

<div class="grid mt-3">


    <div class="card-box card-blue">

        <div class="icon-circle">
            <i class="fa fa-cubes"></i>
        </div>

        <h5>Total Parts</h5>

        <h3>
            <?= number_format($totalParts) ?>
        </h3>

    </div>



    <div class="card-box card-green">

        <div class="icon-circle">
            <i class="fa fa-boxes-stacked"></i>
        </div>

        <h5>Total Stock Quantity</h5>

        <h3>
            <?= number_format($stockItems) ?>
        </h3>

    </div>




    <div class="card-box card-purple">

        <div class="icon-circle">
            <i class="fa fa-dollar-sign"></i>
        </div>

        <h5>Inventory Value</h5>

        <h3>
            Tsh. <?= number_format($inventoryValue,2) ?>
        </h3>

    </div>




    <div class="card-box card-red">

        <div class="icon-circle">
            <i class="fa fa-triangle-exclamation"></i>
        </div>

        <h5>Low Stock Items</h5>

        <h3>
            <?= number_format($lowStock) ?>
        </h3>

    </div>


</div>

<!-- RECENT SALES -->

<div class="table-box">

    <div class="sales-header">

        <div>
            <h5>
                <i class="fa fa-cart-shopping me-2"></i>
                Recent Sales
            </h5>

            <small>
                Latest transactions from your sales system
            </small>
        </div>

    </div>


    <div class="table-responsive mt-4">

        <table class="table sales-table align-middle">

            <thead>

                <tr>
                    <th>#</th>
                    <th>Item Sold</th>
                    <th>Quantity</th>
                    <th>Total Price</th>
                    <th>Customer</th>
                    <th>Date</th>
                </tr>

            </thead>


            <tbody>


            <?php if (!empty($recentSales)): ?>


                <?php $i = 1; ?>


                <?php foreach ($recentSales as $sale): ?>


                    <tr>


                        <td>
                            <span class="number-circle">
                                <?= $i++ ?>
                            </span>
                        </td>



                        <td>

                            <div class="item-name">

                                <i class="fa fa-box"></i>

                                <?= esc($sale['item_name']) ?>

                            </div>

                        </td>



                        <td>

                            <span class="qty-badge">

                                <?= $sale['qty'] ?>

                            </span>

                        </td>



                        <td>

                            <strong class="price">

                                Tsh. <?= number_format($sale['total'],2) ?>

                            </strong>

                        </td>



                        <td>

                            <span class="customer">

                                <i class="fa fa-user me-1"></i>

                                <?= esc($sale['customer_name'] ?? 'Walk In Customer') ?>

                            </span>

                        </td>



                        <td>

                            <span class="date">

                                <i class="fa fa-calendar me-1"></i>

                                <?= date('d M Y', strtotime($sale['created_at'])) ?>

                            </span>

                        </td>


                    </tr>



                <?php endforeach; ?>


            <?php else: ?>


                <tr>

                    <td colspan="6" class="text-center text-muted py-4">

                        <i class="fa fa-cart-shopping fa-2x mb-2"></i>

                        <br>

                        No recent sales found.

                    </td>

                </tr>


            <?php endif; ?>


            </tbody>


        </table>


    </div>


</div>

<?= $this->include('layout/footer'); ?>