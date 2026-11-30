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
    SELECT t.type_id, t.type_name, COUNT(p.p_id) AS product_count
    FROM product_type AS t
    LEFT JOIN product AS p ON t.type_id = p.type_id
    GROUP BY t.type_id, t.type_name
    ORDER BY t.type_id ASC
";
$result = mysqli_query($conn, $query);
?>

<div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead class="table-success">
            <tr>
                <th style="width: 15%;">รหัสประเภท</th>
                <th>ชื่อประเภทสินค้า</th>
                <th class="text-center" style="width: 20%;">จำนวนสินค้าในหมวด</th>
                <th class="text-center" style="width: 12%;">แก้ไข</th>
                <th class="text-center" style="width: 12%;">ลบ</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo (int)$row['type_id']; ?></td>
                        <td><?php echo htmlspecialchars($row['type_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td class="text-center">
                            <span class="badge bg-secondary"><?php echo (int)$row['product_count']; ?> รายการ</span>
                        </td>
                        <td class="text-center">
                            <a href="type.php?act=edit&ID=<?php echo (int)$row['type_id']; ?>" class="btn btn-warning btn-sm">แก้ไข</a>
                        </td>
                        <td class="text-center">
                            <a href="type_form_delete_db.php?ID=<?php echo (int)$row['type_id']; ?>"
                               onclick="return confirm('ต้องการลบประเภทสินค้านี้ใช่หรือไม่?');"
                               class="btn btn-danger btn-sm">ลบ</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">ยังไม่มีข้อมูลประเภทสินค้า</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>