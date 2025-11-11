<?php
    session_start();
    $errors = isset($_SESSION['user_errors']) ? $_SESSION['user_errors'] : [];
    unset($_SESSION['user_errors']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>Design - Sign Up</title>
    <!-- Custom fonts for this template-->
    <link href="admin/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">
    <!-- Custom styles for this template-->
    <link href="admin/css/sb-admin-2.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container">
        <div class="row">
            <div class="col-lg-5">
                <img src="img/login-img.png" style="width: 100%;" alt="Login Image">
            </div>
            <div class="col-lg-7">
                <div class="p-5 mt-5">
                    <div class="text-center">
                        <h1 class="h4 text-gray-900 mb-4">Welcome SIGN UP!</h1>
                    </div>
                    <form class="user" method="post" action="functions/SignUp.php">
                        <div class="row">
                            <div class="col-lg-6">
                                <!-- First Name -->
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-user"
                                        placeholder="First Name" name="firstName">
                                        <?php
                                        if(isset($errors['firstName'])) {
                                        ?>
                                            <span style="font-size: 15px; font-weight: 700; color: red;"><?= $errors['firstName'] ?></span>
                                        <?php } ?>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <!-- Last Name -->
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-user"
                                        placeholder="Last Name" name="lastName">
                                    <?php
                                    if(isset($errors['lastName'])) {
                                    ?>
                                        <span style="font-size: 15px; font-weight: 700; color: red;"><?= $errors['lastName'] ?></span>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-6">
                                <!-- Username -->
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-user"
                                        placeholder="Username" name="username">
                                        <?php
                                        if(isset($errors['username'])) {
                                        ?>
                                            <span style="font-size: 15px; font-weight: 700; color: red;"><?= $errors['username'] ?></span>
                                        <?php } ?>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <!-- Email -->
                                <div class="form-group">
                                    <input type="email" class="form-control form-control-user"
                                        placeholder="Email" name="email">
                                        <?php
                                        if(isset($errors['email'])) {
                                        ?>
                                            <span style="font-size: 15px; font-weight: 700; color: red;"><?= $errors['email'] ?></span>
                                        <?php } ?>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12">
                                <!-- Password -->
                                <div class="form-group">
                                    <input type="password" class="form-control form-control-user"
                                        placeholder="Password" name="password">
                                        <?php
                                        if(isset($errors['password'])) {
                                        ?>
                                            <span style="font-size: 15px; font-weight: 700; color: red;"><?= $errors['password'] ?></span>
                                        <?php } ?>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-6">
                                <!-- Phone -->
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-user"
                                        placeholder="Phone" name="phone">
                                        <?php
                                        if(isset($errors['phone'])) {
                                        ?>
                                            <span style="font-size: 15px; font-weight: 700; color: red;"><?= $errors['phone'] ?></span>
                                        <?php } ?>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <!-- Address -->
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-user"
                                        placeholder="Address" name="address">
                                        <?php
                                        if(isset($errors['address'])) {
                                        ?>
                                            <span style="font-size: 15px; font-weight: 700; color: red;"><?= $errors['address'] ?></span>
                                        <?php } ?>
                                </div>
                            </div>
                        </div>
                        <input type="submit" class="btn btn-primary btn-user btn-block" value="Sign Up"
                                style="font-size: 15px; font-weight: 600;">
                    </form>
                    <hr>
                    <div class="text-center">
                        <a class="small" href="login.php">I already have an account? <span style="font-weight: 700">Login</span></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="admin/vendor/jquery/jquery.min.js"></script>
    <script src="admin/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- Core plugin JavaScript-->
    <script src="admin/vendor/jquery-easing/jquery.easing.min.js"></script>
    <!-- Custom scripts for all pages-->
    <script src="admin/js/sb-admin-2.min.js"></script>
</body>
</html>