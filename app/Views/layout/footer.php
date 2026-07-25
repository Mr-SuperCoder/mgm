</div> <!-- End Page Content -->

<footer style="
    background:#ffffff;
    border-top:1px solid #e5e7eb;
    text-align:center;
    padding:15px;
    color:#6b7280;
    font-size:14px;
">
    &copy; <?= date('Y') ?> MGM Inventory Management System. All Rights Reserved.
</footer>

<!-- =========================
    BOOTSTRAP JS (REQUIRED)
========================= -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

// Toggle Sidebar (Mobile)
function toggleSidebar(){
    document.getElementById('sidebar').classList.toggle('show');
    document.getElementById('overlay').classList.toggle('show');
}

// Close Sidebar
function closeSidebar(){
    document.getElementById('sidebar').classList.remove('show');
    document.getElementById('overlay').classList.remove('show');
}

</script>

</body>
</html>