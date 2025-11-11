<?php
    session_start();
    // Include Header & Sidebar
    require_once "includes/Sidebar.php";
    // Include Topbar
    require_once "includes/Topbar.php";
?>
<!-- Begin Page Content -->
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Admins</h1>
        <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
    </div>

    <!-- Include adminTable &&  addAdmin -->
    <div class="row">
        <?php
            if(!isset($_GET['action'])) {
                require_once 'design/adminTable.php';
            } elseif($_GET['action'] == 'edit') {
                require_once 'design/editAdmin.php';
            }
            
        ?>
    </div>
</div>
<!-- /.container-fluid -->
</div>
<!-- End of Main Content -->

<!-- Include Footer & Scripts File -->
<?php
    require_once "includes/Footer.php";
?>