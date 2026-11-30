<?php
session_start();
if (!isset($_SESSION['level']) || $_SESSION['level'] !== 'admin') {
    header("Location: logout.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: type.php");
    exit();
}

include('connectDB.php');

$type_id   = (int)($_POST['type_id'] ?? 0);
$type_name = trim($_POST['type_name'] ?? '');

if ($type_id <= 0 || $type_name === '') {
    echo "<script>
            alert('ข้อมูลไม่ถูกต้อง กรุณาตรวจสอบอีกครั้ง');
            window.history.back();
          </script>";
    exit();
}

$stmt = mysqli_prepare($conn, "UPDATE product_type SET type_name = ? WHERE type_id = ?");
mysqli_stmt_bind_param($stmt, "si", $type_name, $type_id);
$result = mysqli_stmt_execute($stmt);

mysqli_stmt_close($stmt);
mysqli_close($conn);

if ($result) {
    echo "<script>
            alert('อัปเดตประเภทสินค้าเรียบร้อยแล้ว');
            window.location = 'type.php';
          </script>";
} else {
    echo "<script>
            alert('เกิดข้อผิดพลาดในการอัปเดตข้อมูล');
            window.history.back();
          </script>";
}
exit();
?>