<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['level']) || $_SESSION['level'] !== 'admin') {
    header("Location: logout.php");
    exit();
}

include_once('connectDB.php');

$type_id = isset($_GET['ID']) ? (int)$_GET['ID'] : 0;

$stmt = mysqli_prepare($conn, "SELECT type_id, type_name FROM product_type WHERE type_id = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, "i", $type_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$row) {
    echo "<div class='alert alert-warning'>ไม่พบข้อมูลประเภทสินค้าที่ต้องการแก้ไข</div>";
    return;
}
?>

<form name="edittype" action="type_form_edit_db.php" method="POST" id="edittype">
    <h5 class="mb-3">แก้ไขข้อมูลประเภทสินค้า</h5>

    <input type="hidden" name="type_id" value="<?php echo (int)$row['type_id']; ?>">

    <div class="row mb-4">
        <label for="type_name" class="col-sm-3 col-form-label">ชื่อประเภทสินค้า</label>
        <div class="col-sm-9">
            <input name="type_name" type="text" required class="form-control" id="type_name"
                   value="<?php echo htmlspecialchars($row['type_name'], ENT_QUOTES, 'UTF-8'); ?>"
                   placeholder="กรอกชื่อประเภทสินค้า" minlength="2">
        </div>
    </div>

    <div class="text-end">
        <a href="type.php" class="btn btn-secondary">ยกเลิก</a>
        <button type="submit" class="btn btn-success">บันทึกการแก้ไข</button>
    </div>
</form>