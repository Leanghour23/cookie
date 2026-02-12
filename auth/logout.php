<?php
setcookie('is_admin', '', time() -180);
header('location:../cookie/index.php');