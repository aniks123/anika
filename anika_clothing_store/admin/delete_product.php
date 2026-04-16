<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    if ($id <= 0) {
        header("Location: admin_products.php?error=InvalidProduct");
        exit();
    }

    $query_image = "SELECT image FROM products WHERE id = $id";
    $result_image = mysqli_query($conn, $query_image);
    $row = mysqli_fetch_assoc($result_image);

    if (!$row) {
        header("Location: admin_products.php?error=ProductNotFound");
        exit();
    }

    $image_to_delete = $row['image'];

    $query = "DELETE FROM products WHERE id = $id";

    if (mysqli_query($conn, $query)) {
        if (!empty($image_to_delete) && file_exists("../assets/" . $image_to_delete)) {
            unlink("../assets/" . $image_to_delete);
        }
        
        header("Location: admin_products.php?success=ProductDeleted");
        exit();
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
} else {
    header("Location: admin_products.php");
    exit();
}
?>