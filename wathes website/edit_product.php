<?php
seccin_start();
include('config.php');
ifn(!isset(seccion_start[user_id])) {
    header("location: login.php");
    exit();
}
$id = $_get['id']