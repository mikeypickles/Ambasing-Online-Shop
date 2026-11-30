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

$p_name   = trim($_POST['p_name'] ?? '');
$type_id  = (int)($_POST['type_id'] ?? 0);
$p_price  = (float)($_POST['p_price'] ?? 0);
$p_stock  = (int)($_POST['p_stock'] ?? 0);
$p_detail = trim($_POST['p_detail'] ?? '');
$newname  = '';

if (isset($_FILES['p_img']) && $_FILES['p_img']['error'] === UPLOAD_ERR_OK) {
    $path = "p_img/";
    $ext  = strtolower(pathinfo($_FILES['p_img']['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (!in_array($ext, $allowed, true) || getimagesize($_FILES['p_img']['tmp_name']) === false) {
        echo "<script>
                alert('อนุญาตเฉพาะไฟล์ภาพ jpg, jpeg, png, webp เท่านั้น');
                window.history.back();
              </script>";
        exit();
    }

    $newname = date("Ymd") . mt_rand(100000, 999999) . "." . $ext;
    if (!move_uploaded_file($_FILES['p_img']['tmp_name'], $path . $newname)) {
        echo "<script>
                alert('ไม่สามารถอัปโหลดรูปภาพได้');
                window.history.back();
              </script>";
        exit();
    }
}

$stmt = mysqli_prepare($conn, "
    INSERT INTO product (p_name, type_id, p_price, p_stock, p_detail, p_img)
    VALUES (?, ?, ?, ?, ?, ?)
");
mysqli_stmt_bind_param($stmt, "sidiss", $p_name, $type_id, $p_price, $p_stock, $p_detail, $newname);
$result = mysqli_stmt_execute($stmt);

mysqli_stmt_close($stmt);
mysqli_close($conn);

if ($result) {
    echo "<script>
            alert('เพิ่มข้อมูลสินค้าเรียบร้อยแล้ว');
            window.location = 'product.php';
          </script>";
} else {
    echo "<script>
            alert('เกิดข้อผิดพลาดในการบันทึกข้อมูล');
            window.location = 'product.php';
          </script>";
}
exit();
?>