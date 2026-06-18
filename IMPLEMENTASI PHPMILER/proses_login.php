<?php
session_start();
include 'koneksi.php';

$email = $_POST['email'];
$password = $_POST['password'];

$query = mysqli_query(
    $conn,
    "SELECT * FROM users WHERE email='$email'"
);

if (mysqli_num_rows($query) > 0) {

    $user = mysqli_fetch_assoc($query);

    if (password_verify($password, $user['password'])) {

        $_SESSION['nama'] = $user['nama'];
        $_SESSION['email'] = $user['email'];

        header("Location: dashboard.php");
        exit();

    } else {

        echo "Password salah!";
    }

} else {

    echo "Email belum terdaftar!";
}
?>