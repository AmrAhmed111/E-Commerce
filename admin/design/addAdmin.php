<!-- Form -->
<form id="adminSave">
    <!-- Username -->
    <div class="form-group">
        <label for="exampleInputEmail1">Username</label>
        <input type="text" id="username" name="username" class="form-control">
        <small class="text-danger errors" id="username"></small>
    </div>
    <!-- Password -->
    <div class="form-group">
        <label for="exampleInputEmail1">Password</label>
        <input type="password" id="password" name="password" class="form-control">
        <small class="text-danger errors" id="password"></small>
    </div>
    <!-- Email Address -->
    <div class="form-group">
        <label for="exampleInputEmail1">Email</label>
        <input type="email" id="email" name="email" class="form-control">
        <small class="text-danger errors" id="email"></small>
    </div>
    <!-- Phone -->
    <div class="form-group">
        <label for="exampleInputEmail1">Phone</label>
        <input type="text" id="phone" name="phone" class="form-control">
        <small class="text-danger errors" id="phone"></small>
    </div>
    <!-- Radio button => male -->
    <div class="form-check form-check-inline">
        <input type="radio" checked name="gender" id="inlineRadio1" value="0" class="form-check-input">
        <label for="inlineRadio1" class="form-check-lable mt-1">Male</label>
    </div>
    <!-- Radio button => female -->
    <div class="form-check form-check-inline">
        <input type="radio" name="gender" id="inlineRadio2" value="1" class="form-check-input">
        <label for="inlineRadio2" class="form-check-lable mt-1">Female</label>
    </div>
    <!-- Address -->
    <div class="form-group">
        <label for="exampleInputEmail1">Address</label>
        <input type="text" id="address" name="address" class="form-control">
        <small class="text-danger errors" id="address"></small>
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
                <option value="<?= $privileges['id'] ?>"><?= $privileges['priv_name'] ?></option>
            <?php } ?>
        </select>
    </div>
    <button style="width: 45%; float: left; margin: 10px 15px;" type="submit" class="btn btn-primary">Submit</button>
</form>