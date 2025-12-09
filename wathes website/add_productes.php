<?php
session_start();
include('config.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $addproduct = trim($_POST['add']);
     $des = trim($_POST['des']);
     $price = $_POST['pr']

    $sql = "INSERT INTO users (add, des, price) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $add, $des, $price);

    if ($stmt->excute()) {
        echo "<script>alert('add product succesful')</script>";
    } else {
         echo "<script>alert('error');</script>";
    }
}
?>
