<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['level']) || $_SESSION['level'] !== 'admin') {
    header("Location: logout.php");
    exit();
}

include_once('connectDB.php');

$query = "SELECT type_id, type_name FROM product_type ORDER BY type_id ASC";
$result = mysqli_query($conn, $query);
?>

<form name="addproduct" action="product_form_add_db.php" method="POST" enctype="multipart/form-data">
    <h5 class="mb-3">เพิ่มข้อมูลสินค้าใหม่</h5>

    <div class="row mb-3">
        <label for="input_productname" class="col-sm-3 col-form-label">ชื่อสินค้า</label>
        <div class="col-sm-9">
            <input type="text" name="p_name" id="input_productname" class="form-control" required placeholder="กรอกชื่อสินค้า">
        </div>
    </div>

    <div class="row mb-3">
        <label for="input_producttype" class="col-sm-3 col-form-label">ประเภทสินค้า</label>
        <div class="col-sm-9">
            <select name="type_id" id="input_producttype" class="form-select" required>
                <option value="">-- คลิกเลือกประเภทสินค้า --</option>
                <?php while ($typeRow = mysqli_fetch_assoc($result)): ?>
                    <option value="<?php echo (int)$typeRow['type_id']; ?>">
                        <?php echo htmlspecialchars($typeRow['type_name'], ENT_QUOTES, 'UTF-8'); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
    </div>

    <div class="row mb-3">
        <label for="input_productprice" class="col-sm-3 col-form-label">ราคา (บาท)</label>
        <div class="col-sm-9">
            <input type="number" name="p_price" id="input_productprice" class="form-control" required min="0" step="0.01" placeholder="กรอกราคา">
        </div>
    </div>

    <div class="row mb-3">
        <label for="input_productstock" class="col-sm-3 col-form-label">จำนวน</label>
        <div class="col-sm-9">
            <input type="number" name="p_stock" id="input_productstock" class="form-control" required min="0" step="1" placeholder="กรอกจำนวน">
        </div>
    </div>

    <div class="row mb-3">
        <label for="input_productdetail" class="col-sm-3 col-form-label">รายละเอียด</label>
        <div class="col-sm-9">
            <textarea name="p_detail" id="input_productdetail" class="form-control" rows="5" placeholder="กรอกรายละเอียดสินค้า"></textarea>
        </div>
    </div>

    <div class="row mb-4">
        <label for="p_img" class="col-sm-3 col-form-label">ภาพสินค้า</label>
        <div class="col-sm-9">
            <input type="file" name="p_img" id="p_img" class="form-control" accept="image/*">
        </div>
    </div>

    <div class="text-end">
        <a href="product.php" class="btn btn-secondary">ยกเลิก</a>
        <button type="submit" class="btn btn-success" name="btnadd">บันทึก</button>
    </div>
</form>