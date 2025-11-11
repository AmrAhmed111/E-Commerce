<?php
    require_once "functions/connect.php";
    $id = $_GET['id'];
    $edit_pro = "SELECT * FROM products WHERE id = '$id' ";
    $query = $conn -> query($edit_pro);
    $product = $query -> fetch_assoc();
    $categ_id = $product['cat_id'];

    $errors = isset($_SESSION['errors']) ? $_SESSION['errors'] : [];
    unset($_SESSION['errors']);
?>

<!-- Form -->
<form style="width: 100%" method="post" action="functions/products/proEdit.php" enctype="multipart/form-data">
    <!-- Name -->
    <div class="form-group">
        <input type="hidden" name="id" value="<?= $product['id'] ?>">
        <label for="exampleInputEmail1">Name</label>
        <input type="text" name="name" id="exampleInputEmail1" value="<?= $product['name'] ?>" class="form-control">
    </div>
    <!-- Description -->
    <div class="form-group">
        <label for="exampleInputEmail1">Description</label>
        <textarea name="description" id="exampleInputEmail1" class="form-control" rows="3"><?= $product['description'] ?></textarea>
    </div>
    <!-- Price -->
    <div class="form-group">
        <label for="exampleInputEmail1">Price</label>
        <input type="text" name="price" id="exampleInputEmail1" value="<?= $product['price'] ?>" class="form-control">
    </div>6
    <!-- Sale -->
    <div class="form-group">
        <label for="exampleInputEmail1">Sale</label>
        <input type="text" name="sale" id="exampleInputEmail1" value="<?= $product['sale'] ?>" class="form-control">
    </div>
    <!-- Image -->
    <div class="form-group">
        <div class="py-3">
            <?php
                $select_Images = "SELECT img_name FROM image_product WHERE product_id = '$id'";
                $query = $conn -> query($select_Images);
                foreach($query as $image) {
            ?>
            <img style="width: 50px; height: 50px; border-radius: 50%"
                    src="img-pro/<?= $image['img_name'] ?>" alt="no image">
            <?php } ?>
        </div>
        <label for="exampleInputEmail1">Image</label>
        <input type="file" name="image[]" multiple="" id="exampleInputEmail1" value="" class="form-control pb-5">
    </div>
    <br>
    <!-- Category -->
    <div class="form-group">
        <label for="exampleFormControlSelect1">Category</label>
        <select name="category" id="exampleFormControlSelect1" class="form-control">
            <?php
                require_once "functions/connect.php";
                $sel_cat = "SELECT * FROM category";
                $query = $conn -> query($sel_cat);
                foreach($query as $category) {
            ?>
                <option value="<?= $category['id'] ?>" <?= $category['id'] == $categ_id ? 'selected' : '' ?>>
                    <?= $category['name'] ?>
                </option>
            <?php } ?>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Submit</button>
</form>
<br>