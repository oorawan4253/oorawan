<?php
require_once 'config/session_admin.php';

// ลบ session ทั้งหมด
session_unset();
session_destroy();

// Redirect กลับไปหน้า login
header('Location: login.php');
exit();
?>