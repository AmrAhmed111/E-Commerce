<?php
    require_once 'functions/connect.php';
    $id = $_GET['id'];
    $selectAdmin = "SELECT * FROM admins WHERE id = '$id' ";
    $query = $conn -> query($selectAdmin);
    $admin = $query -> fetch_assoc();
    $privileg_id = $admin['priv_id'];
?>
<!-- Form -->
<form style="width: 100%" method="post" action="functions/adminEdit.php">
    <!-- Username -->
    <div class="form-group">
        <input type="hidden" name="id" value="<?= $admin['id'] ?>">
        <label for="exampleInputEmail1">Username</label>
        <input type="text" name="username" id="exampleInputEmail1" value="<?= $admin['username'] ?>" class="form-control" required>
    </div>
    <!-- Password -->
    <div class="form-group">
        <label for="exampleInputEmail1">Password</label>
        <input type="Password" name="password" id="exampleInputEmail1" value="" class="form-control">
    </div>
    <!-- Email Address -->
    <div class="form-group">
        <label for="exampleInputEmail1">Email</label>
        <input type="text" name="email" id="exampleInputEmail1" value="<?= $admin['email'] ?>" class="form-control" required>
    </div>
    <!-- Phone -->
    <div class="form-group">
        <label for="exampleInputEmail1">Phone</label>
        <input type="text" name="phone" id="exampleInputEmail1" value="<?= $admin['phone'] ?>" class="form-control" required>
    </div>
    <!-- Radio button => male -->
    <div class="form-check form-check-inline">
        <input type="radio" name="gender" id="inlineRadio1" value="0" class="form-check-input"
            <?= $admin['gender'] == 0 ? 'checked' : '' ?>>
        <label for="inlineRadio1" class="form-check-lable mt-1">Male</label>
    </div>
    <!-- Radio button => female -->
    <div class="form-check form-check-inline">
        <input type="radio" name="gender" id="inlineRadio2" value="1" class="form-check-input"
            <?= $admin['gender'] == 1 ? 'checked' : '' ?>>
        <label for="inlineRadio2" class="form-check-lable mt-1">Female</label>
    </div>
    <!-- Address -->
    <div class="form-group">
        <label for="exampleInputEmail1">Address</label>
        <input type="text" name="address" id="exampleInputEmail1" value="<?= $admin['address'] ?>" class="form-control" required>
    </div>
    <!-- Privileges -->
    <div class="form-group">
        <label for="exampleFormControlSelect1">Privileges</label>
        <select name="privileges" id="exampleFormControlSelect1" class="form-control">
            <?php
                require_once "functions/connect.php";
                $sel_priv = "SELECT * FROM privileges";
                $query = $conn -> query($sel_priv);
                foreach($query as $privileges) {
            ?>
                <option value="<?= $privileges['id'] ?>" <?= $privileges['id'] == $privileg_id ? 'selected' : '' ?>>
                    <?= $privileges['priv_name'] ?>
                </option>
            <?php } ?>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Submit</button>
</form>