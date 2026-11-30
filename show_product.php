<?php
include_once('connectDB.php');

$type_id = isset($_GET['type_id']) ? (int)$_GET['type_id'] : 0;
$sort    = $_GET['sort'] ?? 'newest';

// กำหนด Whitelist ของการจัดเรียงเพื่อความปลอดภัย
$orderByMap = [
    'newest'     => 'p.p_id DESC',
    'price_asc'  => 'p.p_price ASC',
    'price_desc' => 'p.p_price DESC',
];
$orderBy = $orderByMap[$sort] ?? 'p.p_id DESC';

if ($type_id > 0) {
    $sql = "SELECT p.*, t.type_name
            FROM product AS p
            INNER JOIN product_type AS t ON p.type_id = t.type_id
            WHERE p.type_id = ?
            ORDER BY {$orderBy}";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $type_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $sql = "SELECT p.*, t.type_name
            FROM product AS p
            INNER JOIN product_type AS t ON p.type_id = t.type_id
            ORDER BY {$orderBy}";
    $result = mysqli_query($conn, $sql);
}

if ($result && mysqli_num_rows($result) > 0):
    while ($row = mysqli_fetch_assoc($result)):
?>
    <div class="col-6 col-md-4 col-lg-3">
        <div class="card h-100 shadow-sm text-center">
            <a href="prd.php?id=<?php echo (int)$row['p_id']; ?>" class="p-2">
                <?php if (!empty($row['p_img'])): ?>
                    <img src="p_img/<?php echo htmlspecialchars($row['p_img'], ENT_QUOTES, 'UTF-8'); ?>"
                         class="card-img-top"
                         style="height: 180px; object-fit: contain;"
                         alt="<?php echo htmlspecialchars($row['p_name'], ENT_QUOTES, 'UTF-8'); ?>">
                <?php else: ?>
                    <div class="d-flex align-items-center justify-content-center bg-secondary-subtle text-muted rounded" style="height: 180px;">
                        ไม่มีรูปภาพ
                    </div>
                <?php endif; ?>
            </a>
            <div class="card-body d-flex flex-column justify-content-between pt-1">
                <div>
                    <span class="badge bg-secondary mb-1"><?php echo htmlspecialchars($row['type_name'], ENT_QUOTES, 'UTF-8'); ?></span>
                    <h6 class="card-title mb-2">
                        <a href="prd.php?id=<?php echo (int)$row['p_id']; ?>" class="text-decoration-none text-dark">
                            <?php echo htmlspecialchars($row['p_name'], ENT_QUOTES, 'UTF-8'); ?>
                        </a>
                    </h6>
                </div>
                <p class="card-text text-danger fw-bold mb-0">
                    ราคา <?php echo number_format((float)$row['p_price'], 2); ?> บาท
                </p>
            </div>
        </div>
    </div>
<?php
    endwhile;
else:
?>
    <div class="col-12 text-center py-5">
        <p class="text-muted fs-5 mb-0">ยังไม่มีสินค้าในหมวดหมู่นี้</p>
    </div>
<?php
endif;

if (isset($stmt)) {
    mysqli_stmt_close($stmt);
}
?>