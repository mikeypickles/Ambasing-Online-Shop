<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['level']) || $_SESSION['level'] !== 'admin') {
    header("Location: logout.php");
    exit();
}

include_once('connectDB.php');

$query = "
    SELECT p.*, t.type_name
    FROM product AS p
    INNER JOIN product_type AS t ON p.type_id = t.type_id
    ORDER BY p.p_id ASC
";
$result = mysqli_query($conn, $query);
?>

<div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead class="table-success">
            <tr>
                <th>รหัสสินค้า</th>
                <th>ประเภทสินค้า</th>
                <th>ชื่อสินค้า</th>
                <th class="text-end">ราคา</th>
                <th class="text-center">จำนวน</th>
                <th class="text-center">รูปภาพ</th>
                <th class="text-center">แก้ไข</th>
                <th class="text-center">ลบ</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo (int)$row['p_id']; ?></td>
                        <td><?php echo htmlspecialchars($row['type_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($row['p_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td class="text-end"><?php echo number_format((float)$row['p_price'], 2); ?></td>
                        <td class="text-center"><?php echo (int)$row['p_stock']; ?></td>
                        <td class="text-center">
                            <?php if (!empty($row['p_img'])): ?>
                                <img src="p_img/<?php echo htmlspecialchars($row['p_img'], ENT_QUOTES, 'UTF-8'); ?>" width="80" class="rounded" alt="product">
                            <?php else: ?>
                                <span class="text-muted small">ไม่มีรูป</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <a href="product.php?act=edit&ID=<?php echo (int)$row['p_id']; ?>" class="btn btn-warning btn-sm">แก้ไข</a>
                        </td>
                        <td class="text-center">
                            <a href="product_form_delete_db.php?ID=<?php echo (int)$row['p_id']; ?>"
                               onclick="return confirm('ต้องการลบสินค้านี้ใช่หรือไม่?');"
                               class="btn btn-danger btn-sm">ลบ</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8" class="text-center text-muted py-4">ยังไม่มีข้อมูลสินค้า</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>