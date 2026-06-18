<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

function kirimEmail($nama, $email)
{
    $mail = new PHPMailer(true);

    try {

        // SMTP Gmail
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;

        // Email Gmail pengirim
        $mail->Username   = 'arisaputra987654@gmail.com';

        // App Password Gmail
        $mail->Password   = 'fchslrrdmeofjcyf';

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Pengirim
        $mail->setFrom(
            'emailanda@gmail.com',
            'Sistem Registrasi Mahasiswa'
        );

        // Penerima
        $mail->addAddress($email, $nama);

        $mail->isHTML(true);

        $mail->Subject = 'Konfirmasi Pendaftaran';

        $mail->Body = "
        <h2>Selamat $nama</h2>

        <p>
        Anda telah berhasil melakukan registrasi pada sistem.
        </p>

        <p>
        Terima kasih.
        </p>
        ";

        $mail->send();

        return true;

    } catch (Exception $e) {

        echo "Email gagal dikirim : " . $mail->ErrorInfo;

        return false;
    }
}
?>