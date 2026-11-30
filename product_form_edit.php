<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['level']) || $_SESSION['level'] !== 'admin') {
    header("Location: logout.php");
    exit();
}

include_once('connectDB.php');

$p_id = isset($_GET['ID']) ? (int)$_GET['ID'] : 0;

$stmt = mysqli_prepare($conn, "
    SELECT p.*, t.type_name
    FROM product AS p
    INNER JOIN product_type AS t ON p.type_id = t.type_id
    WHERE p.p_id = ?
    LIMIT 1
");
mysqli_stmt_bind_param($stmt, "i", $p_id);
mysqli_stmt_execute($stmt);
$result2 = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result2);

if (!$row) {
    echo "<div class='alert alert-warning'>ไม่พบข้อมูลสินค้าที่ต้องการแก้ไข</div>";
    return;
}

$typeResult = mysqli_query($conn, "SELECT type_id, type_name FROM product_type ORDER BY type_id ASC");
?>

<form name="editproduct" action="product_form_edit_db.php" method="POST" enctype="multipart/form-data">
    <h5 class="mb-3">แก้ไขข้อมูลสินค้า</h5>

    <div class="row mb-3">
        <label for="input_productname" class="col-sm-3 col-form-label">ชื่อสินค้า</label>
        <div class="col-sm-9">
            <input type="text" name="p_name" id="input_productname" class="form-control" required
                   value="<?php echo htmlspecialchars($row['p_name'], ENT_QUOTES, 'UTF-8'); ?>">
        </div>
    </div>

    <div class="row mb-3">
        <label for="input_producttype" class="col-sm-3 col-form-label">ประเภทสินค้า</label>
        <div class="col-sm-9">
            <select name="type_id" id="input_producttype" class="form-select" required>
                <option value="">-- คลิกเลือกประเภทสินค้า --</option>
                <?php while ($typeRow = mysqli_fetch_assoc($typeResult)): ?>
                    <option value="<?php echo (int)$typeRow['type_id']; ?>"
                        <?php echo ((int)$typeRow['type_id'] === (int)$row['type_id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($typeRow['type_name'], ENT_QUOTES, 'UTF-8'); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
    </div>

    <div class="row mb-3">
        <label for="input_productprice" class="col-sm-3 col-form-label">ราคา (บาท)</label>
        <div class="col-sm-9">
            <input type="number" name="p_price" id="input_productprice" class="form-control" required min="0" step="0.01"
                   value="<?php echo htmlspecialchars($row['p_price'], ENT_QUOTES, 'UTF-8'); ?>">
        </div>
    </div>

    <div class="row mb-3">
        <label for="input_productstock" class="col-sm-3 col-form-label">จำนวน</label>
        <div class="col-sm-9">
            <input type="number" name="p_stock" id="input_productstock" class="form-control" required min="0" step="1"
                   value="<?php echo (int)$row['p_stock']; ?>">
        </div>
    </div>

    <div class="row mb-3">
        <label for="input_productdetail" class="col-sm-3 col-form-label">รายละเอียด</label>
        <div class="col-sm-9">
            <textarea id="input_productdetail" name="p_detail" class="form-control" rows="5"><?php echo htmlspecialchars($row['p_detail'], ENT_QUOTES, 'UTF-8'); ?></textarea>
        </div>
    </div>

    <div class="row mb-4">
        <label for="p_img" class="col-sm-3 col-form-label">ภาพสินค้า</label>
        <div class="col-sm-9">
            <?php if (!empty($row['p_img'])): ?>
                <div class="mb-2">
                    <img src="p_img/<?php echo htmlspecialchars($row['p_img'], ENT_QUOTES, 'UTF-8'); ?>" width="120" class="rounded border" alt="current">
                </div>
            <?php endif; ?>
            <input type="file" name="p_img" id="p_img" class="form-control" accept="image/*">
            <div class="form-text">เว้นว่างไว้หากไม่ต้องการเปลี่ยนรูปภาพ</div>
        </div>
    </div>

    <input type="hidden" name="p_id" value="<?php echo (int)$row['p_id']; ?>">

    <div class="text-end">
        <a href="product.php" class="btn btn-secondary">ยกเลิก</a>
        <button type="submit" class="btn btn-success" name="btnedit">บันทึกการแก้ไข</button>
    </div>
</form>