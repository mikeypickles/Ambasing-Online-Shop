<?php
session_start();
if (!isset($_SESSION['level']) || $_SESSION['level'] !== 'admin') {
    header("Location: logout.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: product.php");
    exit();
}

include('connectDB.php');

$p_id     = (int)($_POST['p_id'] ?? 0);
$p_name   = trim($_POST['p_name'] ?? '');
$type_id  = (int)($_POST['type_id'] ?? 0);
$p_price  = (float)($_POST['p_price'] ?? 0);
$p_stock  = (int)($_POST['p_stock'] ?? 0);
$p_detail = trim($_POST['p_detail'] ?? '');

// ดึงชื่อรูปเก่าจากฐานข้อมูลโดยตรง
$stmtOld = mysqli_prepare($conn, "SELECT p_img FROM product WHERE p_id = ? LIMIT 1");
mysqli_stmt_bind_param($stmtOld, "i", $p_id);
mysqli_stmt_execute($stmtOld);
$oldRow = mysqli_fetch_assoc(mysqli_stmt_get_result($stmtOld));
mysqli_stmt_close($stmtOld);

$old_img = $oldRow['p_img'] ?? '';
$newname = $old_img;
$uploadedNewImage = false;

if (isset($_FILES['p_img']) && $_FILES['p_img']['error'] === UPLOAD_ERR_OK) {
    $path = "p_img/";
    $ext  = strtolower(pathinfo($_FILES['p_img']['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (!in_array($ext, $allowed, true) || getimagesize($_FILES['p_img']['tmp_name']) === false) {
        echo "<script>
                alert('อนุญาตเฉพาะไฟล์ภาพ jpg, jpeg, png, gif, webp เท่านั้น');
                window.history.back();
              </script>";
        exit();
    }

    $newname = date("Ymd") . mt_rand(100000, 999999) . "." . $ext;
    if (!move_uploaded_file($_FILES['p_img']['tmp_name'], $path . $newname)) {
        echo "<script>
                alert('ไม่สามารถอัปโหลดรูปภาพใหม่ได้');
                window.history.back();
              </script>";
        exit();
    }
    $uploadedNewImage = true;
}

$stmt = mysqli_prepare($conn, "
    UPDATE product
    SET p_name = ?, type_id = ?, p_price = ?, p_stock = ?, p_detail = ?, p_img = ?
    WHERE p_id = ?
");
mysqli_stmt_bind_param($stmt, "sidissi", $p_name, $type_id, $p_price, $p_stock, $p_detail, $newname, $p_id);
$result = mysqli_stmt_execute($stmt);

mysqli_stmt_close($stmt);
mysqli_close($conn);

if ($result) {
    // ลบรูปเก่าทิ้งเมื่ออัปเดตสำเร็จและมีการอัปโหลดรูปใหม่
    if ($uploadedNewImage && !empty($old_img)) {
        $oldFilePath = "p_img/" . basename($old_img);
        if (file_exists($oldFilePath)) {
            unlink($oldFilePath);
        }
    }

    echo "<script>
            alert('อัปเดตข้อมูลสินค้าเรียบร้อยแล้ว');
            window.location = 'product.php';
          </script>";
} else {
    echo "<script>
            alert('เกิดข้อผิดพลาดในการอัปเดตข้อมูล');
            window.history.back();
          </script>";
}
exit();
?>