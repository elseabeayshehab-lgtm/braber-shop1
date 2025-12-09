<?php
session_start();
include('config.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
     $email = trim($_POST['email']);
     $password = password_hash($_POST['password'], PASSWORD_DEFAULT)

    $sql = "INSERT INFO users (username, email, password) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $username, $email, $password);

    if ($stmt->excute()) {
        echo "<script>alert('regisition succesful! reducing to login...');window.location='login.php'</script>";
    } else {
         echo "<script>alert('error: username or email already exists.');</script>";
    }
}
?>

