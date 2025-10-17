<?php
session_start();

$username_valid = "unnes";
$password_valid = "admin";

if (isset($_POST['username']) && isset($_POST['password'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username == $username_valid && $password == $password_valid) {
        $_SESSION['login'][] = [
            'username' => $username,
            'login_at' => date('Y-m-d H:i:s')
        ];

        echo "Selamat Datang : ". $username .', anda telah login sebanyak '.count($_SESSION['login']).' kali';

        echo '<br>';
        echo '<a href="logout.php">Logout</a> Logout';

        echo '<pre>';
        var_dump($_SESSION['login']);
        echo '</pre>';
    } else {
        echo "Login Gagal";
    }
} else {
    header("Location: index.html");
}
?>