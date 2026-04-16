<?php
session_start();
include 'config/db.php';

// Kon Admin ang mo-clear (Tanan ma-delete)
if (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin') {
    mysqli_query($conn, "TRUNCATE TABLE cart");
    header("Location: admin/admin_dashboard.php?status=cleared");
} 
// Kon User ang mo-clear (Iyang cart ra ang ma-delete)
else if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true && !empty($_SESSION['user_id'])) {
    $uid = mysqli_real_escape_string($conn, $_SESSION['user_id']);
    mysqli_query($conn, "DELETE FROM cart WHERE user_id = '$uid'");
    header("Location: cart.php?status=cleared");
} else {
    header("Location: login.php");
}

exit();
?>