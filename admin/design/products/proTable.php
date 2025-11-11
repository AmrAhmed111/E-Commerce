<?php
    // Connect File
    require_once "functions/connect.php";

    // Paganition
    $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
    // Total Count
    $total_Count = "SELECT COUNT(id) AS totalCount FROM products";
    $query = $conn -> query($total_Count);
    $totalCount = (int) $query -> fetch_assoc()['totalCount'];
    // Page Limited
    $pageLimit = 5;
    // Number Of Page
    $pagesNumber = ceil($totalCount / $pageLimit);
    // Offest
    $offest = ($page - 1) * $pageLimit;

    // Validation
    // if ($page < 1 || $page >  10) {
    //     $offest = 0 ;
    // }
    if ($page < 1 || $page > $pagesNumber) {
        $offest = 0 ;
    }

    // if ($_GET['page'] ?? '' < 1 || $_GET['page'] ?? '' > 5 ) {
    //     $offest = 0;
    // }

    $selectProductsQuery = "SELECT * FROM products LIMIT $pageLimit OFFSET $offest";
    $productsResult = $conn -> query($selectProductsQuery);
?>

<!-- Make Table -->
<!-- Button Add User -->
<a href="?action=add" class="btn btn-info mb-4">Add Product</a>

<!-- Form => Delete Selected Row -->
<form style="width: 100%; position: relative;" id="deleteForm" method="post" action="functions/products/deleteSelected.php">
    <!-- Button Delete All -->
    <button type="button" class="btn btn-danger delSelAll" style="height: 38px; position: absolute; right: 5px; top: -55px"
                data-toggle="modal" data-target="#deleteAllModal">
        Delete Selected
    </button>

    <!-- Modal -->
    <div class="modal fade" id="deleteAllModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                Are you sure to delete all selected products
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <!-- <a href="" class="btn btn-danger">Confirm</a> -->
                <button type="submit" name="deleteMultiple" class="btn btn-danger">
                    Confirm
                </button>
            </div>
            </div>
        </div>
    </div>

    <!-- Table -->
    <table class="table table-hover table-bordered table-striped text-center">
        <thead>
            <tr>
                <th>id</th>
                <th>name</th>
                <th>price</th>
                <th>sale</th>
                <th>img</th>
                <th>category</th>
                <th>controls</th>
                <!-- Input Checkbox -->
                <th>
                    <input style="cursor: pointer;" type="checkbox" id="selectAll">
                </th>
            </tr>
        </thead>
        <tbody>
            <?php
                $id = 0;
                $product = $productsResult -> fetch_assoc();
                foreach($productsResult as $Key => $product) {
            ?>
            <tr>
                <td><?= ++$id ?></td>
                <td><?= $product['name'] ?></td>
                <td><?= "$" . $product['price'] ?></td>
                <td><?= $product['sale'] ?></td>
                <!-- Image -->
                <td>
                <?php
                        $id_Product = $product['id'];
                        $select_images = "SELECT img_name FROM image_product WHERE product_id = '$id_Product' ";
                        $query = $conn -> query($select_images);
                        foreach($query as $image) {
                ?>
                    <img style="width: 50px; height: 50px; border-radius: 50%"
                            src="img-pro/<?= $image['img_name'] ?>" alt="no image">
                <?php } ?>
                </td>
                <!-- Category -->
                <td>
                    <?php
                        $cat_id = $product['cat_id'];
                        $select_cat = "SELECT name FROM category WHERE id = '$cat_id' ";
                        $category = $conn -> query($select_cat) -> fetch_assoc();
                        echo $category['name'];
                    ?>
                </td>
                <!-- Buttons => Edit && Delete -->
                <td>
                    <!-- Edit -->
                    <a href="?action=edit&id=<?= $product['id'] ?>" class="btn btn-primary">Edit</a>
                    <!-- Delete -->
                    <!-- Button trigger modal -->
                    <button type="button" class="btn btn-danger proDelete" data-toggle="modal"
                            data-target="#pro_delete" data-id="<?= $product['id'] ?>" data-username="<?= $product['name'] ?>">
                        Delete
                    </button>
                </td>
                <!-- Input Checkbox -->
                <td>
                    <input style="cursor: pointer;" type="checkbox" name="selectedproducts[]" value="<?= $product['id'] ?>">
                </td>
            </tr>
            <?php } ?>

            <!-- Modal -->
            <div class="modal fade" id="pro_delete" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        Are you sure to delete product : <span class="usernamemodel"></span>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-danger confirm-delete" data-id="<?= $product['id'] ?>">Confirm</button>
                    </div>
                    </div>
                </div>
            </div>
        </tbody>
    </table>
</form>

<!-- Pagination -->
<div class="row" style="margin-left: 40%">
    <nav aria-label="Page navigation example">
        <ul class="pagination justify-content-center justify-content-lg-end">
            <?php
                if($page > 1) {
            ?>
                <li class="page-item">
                <a class="page-link" href="?page=<?= $page - 1 ?>" aria-label="Previous">
                    <span aria-hidden="true">«</span>
                </a>
                </li>
            <?php } ?>
            <?php
                for ($i = 1; $i <= $pagesNumber; $i++) {
            ?>
                <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                </li>
            <?php } ?>
            <!-- <li class="page-item"><a class="page-link" href="#">2</a></li>
            <li class="page-item"><a class="page-link" href="#">3</a></li> -->
            <?php
                if ($page < $pagesNumber) {
            ?>
                <li class="page-item">
                <a class="page-link" href="?page=<?= $page + 1 ?>" aria-label="Next">
                    <span aria-hidden="true">»</span>
                </a>
                </li>
            <?php } ?>
        </ul>
    </nav>
</div>

<!-- Modal Delete => Ajax -->
<script src="js/Ajax/proDelete.js"></script>
<script src="js/Ajax/proDelAll.js"></script>

<!-- Scripts On CheckBoxes -->
<script>
    // Get the "Select All" checkbox
    const selectAllCheckbox = document.getElementById('selectAll');

    // Get all the checkboxes in the product rows
    const productCheckboxes = document.querySelectorAll('tbody input[type="checkbox"]');

    // Add an event listener to the "Select All" checkbox
    selectAllCheckbox.addEventListener('change', function() {
        // Set the checked state of all product checkboxes to the same as the "Select All" checkbox
        productCheckboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
    });
</script>