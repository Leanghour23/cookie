<?php
require '../connection.php';   
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $sql = "SELECT password, is_admin FROM tbl_user WHERE email='$email'";
    $result = $conn->query($sql);
    $row = mysqli_fetch_assoc($result);
    if ($password == $row['password']) {
        setcookie('is_admin', $row['is_admin'], time() +180);// 3 minutes
        if ($row['is_admin'] == 1) {
            header('location:../cookie/admin/dashboard.php');
        } else {
            header('location:../cookie/user/user.php');
        }
    } else {
        echo "<script>
        alert('khos hz ke ot sl vin te.....');
        window.location.href = '../cookie/auth/login.php';
    </script>";
        exit();
    }
}
