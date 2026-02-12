<?php
include '../cookie/page/header.php';
?>
<h1 class="text-center">Welcome To Home Page</h1>
<?php 
if (isset($_COOKIE['email'])) {
    echo '
    <a href="../cookie/auth/logout.php" class="btn btn-danger text-center">Logout</a>
    ';
} else {
    echo '
    <a href="../cookie/auth/login.php" class="btn btn-primary text-center">Login</a>
    <a href="../cookie/auth/register.php" class="btn btn-success">Register</a>';
}
?>
<?php include '../cookie/page/footer.php';