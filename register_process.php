<?php
include 'koneksi.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $email = $_POST['email'];
    $fullname = $_POST['fullname'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $lat = $_POST['lat'];
    $lng = $_POST['lng'];

    // Hash password
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Token aktivasi
    $token = bin2hex(random_bytes(32));

    // ============================
    // CEK USERNAME / EMAIL SUDAH DIPAKAI
    // ============================
    $stmt = $koneksi->prepare("SELECT id FROM users WHERE username=? OR email=?");
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        die("Username atau Email sudah dipakai!");
    }

    // ============================
    // UPLOAD FOTO
    // ============================
    $photoName = NULL;

    if (!empty($_FILES['photo']['name'])) {

        $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        $allowed = ['jpg','jpeg','png'];

        if (!in_array(strtolower($ext), $allowed)) {
            die("Foto harus JPG atau PNG");
        }

        if ($_FILES['photo']['size'] > 2 * 1024 * 1024) {
            die("Ukuran foto maksimal 2MB");
        }

        $photoName = "photo_" . time() . "." . $ext;
        move_uploaded_file($_FILES['photo']['tmp_name'], "uploads/" . $photoName);
    }

    // ============================
    // SIMPAN DATA USER
    // ============================
    $stmt = $koneksi->prepare(
        "INSERT INTO users 
        (username, email, password, fullname, phone, address, photo, lat, lng, is_active, activation_token)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 0, ?)"
    );

    // Semua parameter = string
    $stmt->bind_param(
        "ssssssssss",
        $username, $email, $password, $fullname, $phone, $address,
        $photoName, $lat, $lng, $token
    );

    $stmt->execute();

    // ============================
    // KIRIM EMAIL AKTIVASI
    // ============================
    $activation_link = "http://localhost/laundry/activate.php?token=" . $token;

    $mail = new PHPMailer(true);

    try {
        // SMTP Gmail
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'laundryonlinebpmmd@gmail.com';
        $mail->Password   = 'tuhanyesusmemberkati';
        $mail->SMTPSecure = 'ssl';
        $mail->Port       = 465;

        // Kirim ke user
        $mail->setFrom('laundryonlinebpmmd@gmail.com', 'Laundry Online');
        $mail->addAddress($email);

        // Isi email
        $mail->isHTML(true);
        $mail->Subject = 'Aktivasi Akun Laundry Online';
        $mail->Body    =
            "Halo <b>$fullname</b>,<br><br>
            Klik link berikut untuk aktivasi akun Anda:<br>
            <a href='$activation_link'>$activation_link</a><br><br>
            Terima kasih.";

        $mail->send();
        echo "Registrasi berhasil! Silakan cek email Anda untuk aktivasi akun.";
    } catch (Exception $e) {
        echo "Email gagal dikirim. Error: {$mail->ErrorInfo}";
    }
}
?>