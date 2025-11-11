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
        <h1 class="h3 mb-0 text-gray-800">Messages</h1>
        <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
    </div>

    <!-- Include adminTable &&  addAdmin -->
    <div class="row">
        <div class="col-lg-12">
            <table class="table table-hover table-bor dered table-striped text-center mt-5">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>View</th>
                        <th>Controls</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        require_once "functions/connect.php";
                        $selectMessage = "SELECT * FROM message";
                        $query = $conn -> query($selectMessage);
                        $id = 0;
                        foreach($query as $message) {
                    ?>
                    <tr>
                        <td><?= ++$id ?></td>
                        <td><?= $message['name'] ?></td>
                        <td><?= $message['email'] ?></td>
                        <td><?= $message['phone'] ?></td>
                        <td class="view"><?= $message['view'] == '1' ? 'Read' : "Unread" ?></td>
                        <td>
                            <!-- Button trigger modal => View Message -->
                            <button type="button" class="btn btn-primary modalbtn" data-toggle="modal" data-target="#messageModal"
                                        data-id="<?= $message['id'] ?>">
                                View Message
                            </button>
                        </td>
                    </tr>
                    <?php } ?>
                    <!-- Modal -->
                    <div class="modal fade" id="messageModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Message Modal</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <?= $message['message'] ?>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                <button type="button" class="btn btn-primary">Save changes</button>
                            </div>
                            </div>
                        </div>
                    </div>
                </tbody>
            </table>
        </div>
    </div>
</div>
<!-- /.container-fluid -->
</div>
<!-- End of Main Content -->

<!-- Include Footer & Scripts File -->
<?php
    require_once "includes/Footer.php";
?>
<!-- View Message With Ajax -->
<Script src="js/Ajax/viewMessage.js"></Script>