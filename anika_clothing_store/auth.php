<?php
session_start();
include 'config/db.php';

if (isset($_GET['token'])) {
    $id_token = $_GET['token'];
    $url = "https://oauth2.googleapis.com/tokeninfo?id_token=" . $id_token;
    $response = file_get_contents($url);
    $user_data = json_decode($response, true);

    if (isset($user_data['email'])) {
        $google_id = $user_data['sub']; 
        $name = mysqli_real_escape_string($conn, $user_data['name']);
        $email = mysqli_real_escape_string($conn, $user_data['email']);
        
        $pic = mysqli_real_escape_string($conn, $user_data['picture']); 
        $check_user = mysqli_query($conn, "SELECT * FROM users WHERE google_id = '$google_id'");

        if (mysqli_num_rows($check_user) > 0) {
            mysqli_query($conn, "UPDATE users SET profile_pic = '$pic' WHERE google_id = '$google_id'");
            
            $user = mysqli_fetch_assoc($check_user);
            $_SESSION['user_role'] = $user['role'];
        } else {
            mysqli_query($conn, "INSERT INTO users (google_id, name, email, profile_pic, role) 
                               VALUES ('$google_id', '$name', '$email', '$pic', 'user')");
            $_SESSION['user_role'] = 'user';
        }

        $_SESSION['logged_in'] = true;
        $_SESSION['user_id']    = $user_data['sub']; 
        $_SESSION['user_name']  = $user_data['name'];
        $_SESSION['user_email'] = $user_data['email'];
        $_SESSION['user_image'] = $user_data['picture']; 

        if ($_SESSION['user_role'] == 'admin') {
            header("Location: admin/admin_dashboard.php");
            exit();
        } else {
            header("Location: index.php"); 
            exit();
        }

    } 
} 
?>  