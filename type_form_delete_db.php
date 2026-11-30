<?php
session_start();
if (!isset($_SESSION['level']) || $_SESSION['level'] !== 'admin') {
    header("Location: logout.php");
    exit();
}

include('connectDB.php');

$type_id = isset($_GET['ID']) ? (int)$_GET['ID'] : 0;

// ตรวจสอบก่อนว่ายังมีสินค้าผูกอยู่กับประเภทนี้หรือไม่
$stmtCheck = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM product WHERE type_id = ?");
mysqli_stmt_bind_param($stmtCheck, "i", $type_id);
mysqli_stmt_execute($stmtCheck);
$checkRow = mysqli_fetch_assoc(mysqli_stmt_get_result($stmtCheck));
mysqli_stmt_close($stmtCheck);

if ((int)($checkRow['total'] ?? 0) > 0) {
    mysqli_close($conn);
    echo "<script>
            alert('ไม่สามารถลบประเภทสินค้านี้ได้ เนื่องจากยังมีสินค้าอยู่ในหมวดหมู่นี้ กรุณาย้ายหรือลบสินค้าก่อน');
            window.location = 'type.php';
          </script>";
    exit();
}

$stmtDel = mysqli_prepare($conn, "DELETE FROM product_type WHERE type_id = ?");
mysqli_stmt_bind_param($stmtDel, "i", $type_id);
$result = mysqli_stmt_execute($stmtDel);

mysqli_stmt_close($stmtDel);
mysqli_close($conn);

if ($result) {
    echo "<script>
            alert('ลบประเภทสินค้าเรียบร้อยแล้ว');
            window.location = 'type.php';
          </script>";
} else {
    echo "<script>
            alert('เกิดข้อผิดพลาดในการลบข้อมูล');
            window.location = 'type.php';
          </script>";
}
exit();
?>