<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>MGM Inventory System</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>

/* ==========================
   ROOT VARIABLES
========================== */

:root{

    --sidebar-width:260px;

    --primary:#2563eb;

    --bg:#f4f7fc;

    --text:#1e293b;

}



/* ==========================
   GLOBAL
========================== */

*{

    margin:0;
    padding:0;
    box-sizing:border-box;

}


body{

    font-family:'Segoe UI',sans-serif;

    background:var(--bg);

    color:var(--text);

}



/* ==========================
   TOPBAR
========================== */


.topbar{

    position:fixed;

    top:0;
    left:0;
    right:0;

    height:72px;

    background:white;

    display:flex;

    align-items:center;

    padding:0 25px;

    z-index:1100;

    box-shadow:
    0 5px 20px rgba(0,0,0,.08);

}



.top-left{

    display:flex;

    align-items:center;

    flex:1;

}



/* MOBILE BUTTON */

.mobile-menu-btn{

    display:none;

    width:42px;

    height:42px;

    border:none;

    border-radius:12px;

    background:#2563eb;

    color:white;

    font-size:18px;

    margin-right:12px;
    cursor:pointer;


}



/* LOGO */

.logo{

    display:flex;

    align-items:center;

    gap:12px;

}



.logo img{

    width:45px;

    height:45px;

    border-radius:50%;

    object-fit:cover;

    border:3px solid #dbeafe;

}



.logo span{

    font-size:20px;

    font-weight:800;

    color:#2563eb;

}



/* USER AREA */

.user-area{

    display:flex;

    align-items:center;

    gap:15px;

}



.user-area span{

    background:#eff6ff;

    color:#2563eb;

    padding:8px 15px;

    border-radius:20px;

    font-weight:600;

}



.logout-btn{

    background:#ef4444;

    color:white;

    padding:9px 18px;

    border-radius:12px;

    text-decoration:none;

    font-weight:600;

    transition:.3s;

}



.logout-btn:hover{

    background:#dc2626;

}



/* ==========================
   SIDEBAR
========================== */


.sidebar{

    position:fixed;

    top:72px;

    left:0;

    width:var(--sidebar-width);

    height:calc(100vh - 72px);

    background:
    linear-gradient(180deg,#111827,#020617);

    padding:22px 15px;

    overflow-y:auto;

    z-index:1200;

    transition:.35s ease;

}


.sidebar-overlay{

    display:none;

    position:fixed;

    top:72px;

    left:0;

    width:100%;

    height:calc(100vh - 72px);

    background:rgba(0,0,0,.45);

    z-index:1100;

}


.sidebar-overlay.show{

    display:block;

}

.sidebar-title{

    color:#60a5fa;

    font-size:12px;

    font-weight:700;

    letter-spacing:1px;

    margin-bottom:18px;

}



/* NORMAL LINKS */

.sidebar a{

    display:flex;

    align-items:center;

    gap:12px;

    color:#e2e8f0;

    text-decoration:none;

    padding:12px 14px;

    border-radius:12px;

    margin-bottom:7px;

    transition:.3s;

}



.sidebar a:hover{

    background:#1e293b;

    color:white;

    transform:translateX(4px);

}



.sidebar a.active{

    background:

    linear-gradient(135deg,#2563eb,#3b82f6);

    color:white;

    box-shadow:

    0 8px 20px rgba(37,99,235,.35);

}



/* ==========================
   DROPDOWN MENU
========================== */


.menu-group{

    margin-bottom:10px;

}



.menu-toggle{

    display:flex;

    align-items:center;

    justify-content:space-between;

    padding:12px 14px;

    border-radius:12px;

    color:#e2e8f0;

    cursor:pointer;

    transition:.3s;

}



.menu-toggle:hover{

    background:#1e293b;

}



.menu-group.open .menu-toggle{

    background:#172554;

    border-left:4px solid #3b82f6;

}



.arrow{

    transition:.3s;

}



.menu-group.open .arrow{

    transform:rotate(180deg);

}



/* SUBMENU */

.submenu{

    display:none;

    margin-left:15px;

    padding-left:12px;

    border-left:1px solid rgba(255,255,255,.15);

    margin-top:8px;

}



.menu-group.open .submenu{

    display:block;

}



.submenu a{

    font-size:14px;

    padding:10px 12px;

    color:#cbd5e1;

}



/* ==========================
   PAGE
========================== */


.page{

    margin-top:72px;

    margin-left:var(--sidebar-width);

    padding:28px;

}



/* ==========================
   MOBILE RESPONSIVE
========================== */


@media(max-width:768px){


    .mobile-menu-btn{

        display:flex;

        align-items:center;

        justify-content:center;

    }



   .sidebar{

    left:-280px;

}






    .sidebar.show{

        left:0;

    }



    .page{

        margin-left:0;

        padding:18px;

    }



    .logo span{

        display:none;

    }



    .user-area span{

        display:none;

    }



    .logout-btn{

        padding:8px 12px;

    }

}


</style>
</head>

<body>

<?php $uri = uri_string(); ?>

<!-- TOPBAR -->
<div class="topbar">

    <div class="top-left">
        <button type="button" class="mobile-menu-btn" onclick="toggleSidebar()">
          <i class="fas fa-bars"></i>
       </button>
        <div class="logo">
            <img src="/images/logo.jpeg" alt="MGM Logo">
            <span>MGM System</span>
        </div>
    </div>

    <div class="user-area">
        <span><i class="fas fa-user"></i> Admin</span>

        <a href="<?= site_url('logout') ?>" class="logout-btn">
            <i class="fas fa-right-from-bracket me-1"></i>
            Logout
        </a>
    </div>

</div>

<!-- SIDEBAR -->
<div class="sidebar">

    <div class="sidebar-title">Main Menu</div>

    <a href="<?= base_url('dashboard') ?>" class="<?= $uri == 'dashboard' ? 'active' : '' ?>">
        <i class="fas fa-home"></i> Dashboard
    </a>

    <!-- ONLY FIX: AUTO OPEN BASED ON URL -->
    <div class="menu-group <?= (strpos($uri, 'inventory') !== false) ? 'open' : '' ?>">

        <div class="menu-toggle" onclick="toggleMenu(this)">
            <span><i class="fas fa-box"></i> Inventory Management</span>
            <i class="fas fa-chevron-down arrow"></i>
        </div>

        <div class="submenu">
            <a href="<?= site_url('inventory/items') ?>">Items</a>
            <a href="<?= site_url('inventory/categories') ?>">Categories</a>
            <a href="<?= site_url('inventory/suppliers') ?>">Suppliers</a>
            <a href="<?= site_url('inventory/parts') ?>">Buy Spare parts</a>
           
            <a href="<?= site_url('inventory/purchase-orders') ?>">Purchase Orders</a>
            
            

        </div>
    </div>

    <div class="menu-group <?= (strpos($uri, 'sales') !== false) ? 'open' : '' ?>">

    <div class="menu-toggle" onclick="toggleMenu(this)">
        <span><i class="fas fa-cart-shopping"></i> Sales</span>
        <i class="fas fa-chevron-down arrow"></i>
    </div>

    <div class="submenu">

        <a href="<?= site_url('sales/customers') ?>">Customers</a>

        <a href="<?= site_url('sales/sell') ?>">Sell</a>

        

        <a href="<?= site_url('sales/quotations') ?>">Quotations</a>

        <a href="<?= site_url('sales/payments') ?>">Payments</a>

        

    </div>

</div>

    <<div class="menu-group <?= (strpos($uri, 'reports') !== false || strpos($uri, 'inventory/reports') !== false) ? 'open' : '' ?>">

    <div class="menu-toggle" onclick="toggleMenu(this)">

        <span>
            <i class="fas fa-chart-line"></i>
            Reports
        </span>

        <i class="fas fa-chevron-down arrow"></i>

    </div>


    <div class="submenu">


        <!-- SALES REPORT -->
       <a href="<?= site_url('sales/report') ?>">

            <i class="fas fa-file-invoice-dollar"></i>
            Sales Report

        </a>



        <!-- PURCHASE REPORT -->
        <a href="<?= site_url('inventory/reports/purchase') ?>">

            <i class="fas fa-cart-plus"></i>
            Purchase Report

        </a>



        <!-- STOCK REPORT -->
        <a href="<?= site_url('inventory/reports/stock') ?>">

            <i class="fas fa-boxes-stacked"></i>
            Stock Report

        </a>


    </div>

</div>

    <div class="menu-group <?= (strpos($uri, 'admin') !== false) ? 'open' : '' ?>">
        <div class="menu-toggle" onclick="toggleMenu(this)">
            <span><i class="fas fa-users"></i> Administration</span>
            <i class="fas fa-chevron-down arrow"></i>
        </div>
        <div class="submenu">
            <a href="<?= site_url('admin/users') ?>">Users</a>
            <a href="#">Settings</a>
        </div>
    </div>

</div>

<!-- PAGE -->

<div class="sidebar-overlay" onclick="toggleSidebar()"></div>
<div class="page">

<script>

function toggleMenu(el){

    el.parentElement.classList.toggle('open');

}


function toggleSidebar(){

    let sidebar = document.querySelector('.sidebar');

    let overlay = document.querySelector('.sidebar-overlay');


    sidebar.classList.toggle('show');

    overlay.classList.toggle('show');

}

</script>
