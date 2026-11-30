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

$type_name = trim($_POST['type_name'] ?? '');

if ($type_name === '') {
    echo "<script>
            alert('กรุณากรอกชื่อประเภทสินค้า');
            window.history.back();
          </script>";
    exit();
}

$stmt = mysqli_prepare($conn, "INSERT INTO product_type (type_name) VALUES (?)");
mysqli_stmt_bind_param($stmt, "s", $type_name);
$result = mysqli_stmt_execute($stmt);

mysqli_stmt_close($stmt);
mysqli_close($conn);

if ($result) {
    echo "<script>
            alert('เพิ่มประเภทสินค้าเรียบร้อยแล้ว');
            window.location = 'type.php';
          </script>";
} else {
    echo "<script>
            alert('เกิดข้อผิดพลาดในการบันทึกข้อมูล');
            window.location = 'type.php';
          </script>";
}
exit();
?>