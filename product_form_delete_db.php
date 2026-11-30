<?php
session_start();
if (!isset($_SESSION['level']) || $_SESSION['level'] !== 'admin') {
    header("Location: logout.php");
    exit();
}

include('connectDB.php');

$p_id = isset($_GET['ID']) ? (int)$_GET['ID'] : 0;

// ดึงชื่อไฟล์รูปก่อนลบข้อมูล
$stmtImg = mysqli_prepare($conn, "SELECT p_img FROM product WHERE p_id = ? LIMIT 1");
mysqli_stmt_bind_param($stmtImg, "i", $p_id);
mysqli_stmt_execute($stmtImg);
$row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmtImg));
mysqli_stmt_close($stmtImg);

$stmtDel = mysqli_prepare($conn, "DELETE FROM product WHERE p_id = ?");
mysqli_stmt_bind_param($stmtDel, "i", $p_id);
$result = mysqli_stmt_execute($stmtDel);

mysqli_stmt_close($stmtDel);
mysqli_close($conn);

if ($result) {
    if (!empty($row['p_img'])) {
        $filePath = "p_img/" . basename($row['p_img']);
        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }
    echo "<script>
            alert('ลบข้อมูลสินค้าเรียบร้อยแล้ว');
            window.location = 'product.php';
          </script>";
} else {
    echo "<script>
            alert('เกิดข้อผิดพลาดในการลบข้อมูล');
            window.location = 'product.php';
          </script>";
}
exit();
?>