<?php

include 'koneksi.php';
include 'kirim_email.php';

$nama = $_POST['nama'];
$email = $_POST['email'];

$password = password_hash(
    $_POST['password'],
    PASSWORD_DEFAULT
);

// Simpan ke database
$sql = "INSERT INTO users(nama,email,password)
        VALUES('$nama','$email','$password')";

$query = mysqli_query($conn, $sql);

if ($query) {

    // Kirim email konfirmasi
    kirimEmail($nama, $email);

    header("Location: halaman_sukses.php");

} else {

    echo "Registrasi gagal";
}
?>