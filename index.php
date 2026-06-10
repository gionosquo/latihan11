<?php
// 1. autoloading
require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$status = ""; 

// 2. fungsi mengirim email
if (isset($_POST['tombol_daftar'])) {
    $email_tujuan = $_POST['input_email'];

    $mail = new PHPMailer(true);

    try {
        // konfigurasi SMTP google
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        
        
        $mail->Username   = 'gionsouhuwat01@gmail.com'; 
        $mail->Password   = 'ijtv xqaa trqo aaiv'; 
        
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // pengirim dan penerima
        $mail->setFrom('gionsouhuwat01@gmail.com', 'Sistem Pendaftaran');
        $mail->addAddress($email_tujuan); 

        // konten email notifikasi
        $mail->isHTML(true);
        $mail->Subject = 'Konfirmasi Pendaftaran Berhasil';
        $mail->Body    = 'congrats! Pendaftaran kamu telah berhasil dikonfirmasi oleh sistem.';

        $mail->send();
        $status = "<p style='color: green; font-weight: bold;'>Berhasil! Email konfirmasi dikirim ke: $email_tujuan</p>";
    } catch (Exception $e) {
        $status = "<p style='color: red; font-weight: bold;'>Gagal! Error: {$mail->ErrorInfo}</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Latihan PHPMailer </title>
</head>
<body>

    <h2>Form Konfirmasi Pendaftaran</h2>
    
    <?php echo $status; ?>

    <form action="" method="POST">
        <label>Masukkan Alamat Email Anda:</label><br>
        <input type="email" name="input_email" required placeholder="contoh@email.com">
        <br><br>
        <button type="submit" name="tombol_daftar">Daftar </button>
    </form>

</body>
</html>