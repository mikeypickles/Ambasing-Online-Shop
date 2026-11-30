<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['level']) || $_SESSION['level'] !== 'admin') {
    header("Location: logout.php");
    exit();
}
?>

<form name="addtype" action="type_form_add_db.php" method="POST" id="addtype">
    <h5 class="mb-3">เพิ่มข้อมูลประเภทสินค้าใหม่</h5>

    <div class="row mb-4">
        <label for="type_name" class="col-sm-3 col-form-label">ชื่อประเภทสินค้า</label>
        <div class="col-sm-9">
            <input name="type_name" type="text" required class="form-control" id="type_name" placeholder="กรอกชื่อประเภทสินค้า" minlength="2">
        </div>
    </div>

    <div class="text-end">
        <a href="type.php" class="btn btn-secondary">ยกเลิก</a>
        <button type="submit" class="btn btn-success">บันทึก</button>
    </div>
</form>