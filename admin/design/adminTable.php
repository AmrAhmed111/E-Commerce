<?php
    // session_start();
    require_once "functions/connect.php";
    
    // Assuming the logged-in user's privilege ID is stored in a session variable
    $logged_in_priv_id = $_SESSION['privileges'];
    if($logged_in_priv_id == 3) {
        // echo "you don`t have role here";
        echo "<p style='font-size: 22px; font-weight: 800; color: red; text-align: center; position: relative; left: 36%'>
            You Don't Have Role Here
            </p>";
        echo "<a href='index.php' style='text-decoration: none;
                                        position: relative;
                                        top: 100px;
                                        left: 190px;
                                        background: blueviolet;
                                        width: 150px;
                                        color: white;
                                        font-size: 16px;
                                        font-weight: 800;
                                        text-align: center;
                                        padding: 20px;
                                        border-radius: 30px;'>
            Go Back</a>";
    } else {

?>

<!-- Make Table -->
<!-- Button Add User -->
<?php
if($_SESSION['privileges'] == '1') {
?>
    <button id="add-admin" type="button" class="btn btn-info" data-toggle="modal" data-target="#add_modal">
        Add Admin
    </button>
<?php } ?>

<!-- Modal Form Add Admin -->
<div class="modal fade" id="add_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Admin</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
                <div class="modal-body">
                    <div id="message"></div>
                    <?php
                        require_once "addAdmin.php";
                    ?>
                    <button style="width: 45%; margin-top: 10px;" type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
        </div>
    </div>
</div>

<div class="show-message my-3"></div>

<!-- Table -->
<table id="myTable" class="table table-hover table-bordered table-striped text-center mt-5">
    <thead>
        <tr>
            <th>id</th>
            <th>username</th>
            <th>address</th>
            <th>phone</th>
            <th>email</th>
            <th>gender</th>
            <th>privileges</th>
            <th>controls</th>
        </tr>
    </thead>
    <tbody>
        <?php
            require_once "functions/connect.php";
            $select_admins = 'SELECT * FROM admins';
            $query = $conn -> query($select_admins);
            $id = 0;
            foreach($query as $admin) {
                // if($admin["priv_id"] == 1 ){
                //     continue;
                // }
                if (
                    ($logged_in_priv_id == 1 && $admin["priv_id"] == 1) || // Owner: hide Owner
                    ($logged_in_priv_id == 2 && in_array($admin["priv_id"], [1, 2])) || // Admin: hide Owner and Admin
                    ($logged_in_priv_id == 3 && in_array($admin["priv_id"], [1, 2, 3])) // Supervisor: hide Owner, Admin, and Supervisor
                ) {
                    continue;
                }

        ?>
        <tr>
            <td><?= ++$id ?></td>
            <td><?= $admin['username'] ?></td>
            <td><?= $admin['address'] ?></td>
            <td><?= $admin['phone'] ?></td>
            <td><?= $admin['email'] ?></td>
            <td><?= $admin['gender'] == 0 ? 'Male' : 'Female' ?></td>
            <!-- Privileges -->
            <td>
                <?php
                    // require_once "functions/connect.php";
                    $priv_id = $admin['priv_id'];
                    $select_priv = "SELECT priv_name FROM privileges WHERE id = '$priv_id' ";
                    $privileges = $conn -> query($select_priv) -> fetch_assoc();
                    echo $privileges['priv_name'];
                ?>
            </td>
            <!-- Button Controls -->
            <td>
                <!-- Edit -->
                <a href="?action=edit&id=<?= $admin['id'] ?>" class="btn btn-primary">Edit</a>
                <!-- Delete -->
                <!-- Button trigger modal -->
                <button type="button" class="btn btn-danger modalBtn" data-toggle="modal"
                    data-target="#delete_modal" data-id="<?= $admin['id'] ?>" data-username="<?= $admin['username'] ?>">
                    Delete
                </button>
            </td>
        </tr>
        <?php } ?>
        <!-- Modal -->
        <div class="modal fade" id="delete_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Delete Admin</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    Are you sure to delete admin : <span class="usrnamemodel"></span>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-danger confirm-delete" data-id="<?= $admin['id'] ?>">Confirm</button>
                </div>
                </div>
            </div>
        </div>
    </tbody>
</table>
<?php } ?>

<!-- Modal Delete => Ajax -->
<script src="js/Ajax/adminDelete.js"></script>
<!-- Modal Add Admin => Ajax -->
<script src="js/Ajax/addAdmin.js"></script>