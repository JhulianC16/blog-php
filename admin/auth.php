<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: /blog-php/admin/login.php');
    exit;
}
