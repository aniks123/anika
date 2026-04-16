<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || empty($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = mysqli_real_escape_string($conn, $_SESSION['user_id']);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $total_amount_value = isset($_POST['total']) ? (float) $_POST['total'] : 0;

    if ($total_amount_value <= 0) {
        header("Location: cart.php?status=invalid-total");
        exit();
    }

    $order_sql = "INSERT INTO orders (user_id, total_amount, status) VALUES ('$user_id', '$total_amount_value', 'Pending')";

    if (mysqli_query($conn, $order_sql)) {
        
        // Human ma-save ang order, DELETE na ang sulod sa cart
        $delete_cart_sql = "DELETE FROM cart WHERE user_id = '$user_id'";

        if (mysqli_query($conn, $delete_cart_sql)) {
            echo "<script>
                    alert('Order Placed Successfully! Your cart is now empty.'); 
                    window.location.href='index.php'; 
                  </script>";
            exit();
        } else {
            echo "Error sa pag-delete sa cart: " . mysqli_error($conn);
        }
    } else {
        echo "Error sa pag-save sa order: " . mysqli_error($conn);
    }
} else {
    header("Location: index.php");
    exit();
}
?>