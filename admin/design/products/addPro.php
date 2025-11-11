<?php

    $errors = isset($_SESSION['errors']) ? $_SESSION['errors'] : [];
    unset($_SESSION['errors']);

?>
<!-- Form -->
<form style="width: 100%" method="post" action="functions/products/proAdd.php" enctype="multipart/form-data">
    <!-- Name -->
    <div class="form-group">
        <label for="exampleInputEmail1">Name</label>
        <input type="text" name="name" id="exampleInputEmail1" value="" class="form-control">
        <!-- If there is an error in the text, it will appear -->
        <?php
        if(isset($errors['name'])) {
        ?>
            <span style="font-size: 18px; font-weight: 700; color: red;"><?= $errors['name'] ?></span>
        <?php } ?>
    </div>
    <!-- Description -->
    <div class="form-group">
        <label for="exampleInputEmail1">Description</label>
        <textarea name="description" id="exampleInputEmail1" class="form-control" rows="3"></textarea>
        <!-- If there is an error in the text, it will appear -->
        <?php
        if(isset($errors['description'])) {
        ?>
            <span style="font-size: 18px; font-weight: 700; color: red;"><?= $errors['description'] ?></span>
        <?php } ?>
    </div>
    <!-- Price -->
    <div class="form-group">
        <label for="exampleInputEmail1">Price</label>
        <input type="text" name="price" id="exampleInputEmail1" value="" class="form-control">
        <!-- If there is an error in the text, it will appear -->
        <?php
        if(isset($errors['price'])) {
        ?>
            <span style="font-size: 18px; font-weight: 700; color: red;"><?= $errors['price'] ?></span>
        <?php } ?>
    </div>
    <!-- Sale -->
    <div class="form-group">
        <label for="exampleInputEmail1">Sale</label>
        <input type="text" name="sale" id="exampleInputEmail1" value="" class="form-control">
        <!-- If there is an error in the text, it will appear -->
        <?php
        if(isset($errors['sale'])) {
        ?>
            <span style="font-size: 18px; font-weight: 700; color: red;"><?= $errors['sale'] ?></span>
        <?php } ?>
    </div>
    <!-- Image -->
    <div class="form-group">
        <label for="exampleInputEmail1">Image</label>
        <input type="file" name="image[]" multiple="" id="exampleInputEmail1" value="" class="form-control pb-5">
        <!-- If there is an error in the text, it will appear -->
        <?php
        if(isset($errors['image'])) {
        ?>
            <span style="font-size: 18px; font-weight: 700; color: red;"><?= $errors['image'] ?></span>
        <?php } ?>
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
                <option value="<?= $category['id'] ?>"><?= $category['name'] ?></option>
            <?php } ?>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Submit</button>
</form>
<br>