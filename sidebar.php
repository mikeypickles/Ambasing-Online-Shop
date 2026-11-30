<?php
include_once('connectDB.php');

$currentTypeId = isset($_GET['type_id']) ? (int)$_GET['type_id'] : 0;
$currentSort   = $_GET['sort'] ?? 'newest';
$currentPage   = basename($_SERVER['PHP_SELF']);

// ดึงประเภทสินค้าพร้อมนับจำนวนสินค้าในแต่ละหมวด
$sidebarSql = "
    SELECT t.type_id, t.type_name, COUNT(p.p_id) AS total_items
    FROM product_type AS t
    LEFT JOIN product AS p ON t.type_id = p.type_id
    GROUP BY t.type_id, t.type_name
    ORDER BY t.type_id ASC
";
$sidebarTypes = mysqli_query($conn, $sidebarSql);

// นับจำนวนสินค้าทั้งหมด
$totalAllRes = mysqli_query($conn, "SELECT COUNT(*) AS total FROM product");
$totalAll    = ($totalAllRes && $r = mysqli_fetch_assoc($totalAllRes)) ? (int)$r['total'] : 0;

// สร้าง URL สำหรับตัวกรองเรียงลำดับโดยยังคงค่าหมวดหมู่เดิมไว้
$baseQuery = [];
if ($currentTypeId > 0) {
    $baseQuery['type_id'] = $currentTypeId;
}
$urlNewest    = 'index.php?' . http_build_query(array_merge($baseQuery, ['sort' => 'newest']));
$urlPriceAsc  = 'index.php?' . http_build_query(array_merge($baseQuery, ['sort' => 'price_asc']));
$urlPriceDesc = 'index.php?' . http_build_query(array_merge($baseQuery, ['sort' => 'price_desc']));
?>

<!-- หมวดหมู่สินค้า -->
<div class="list-group mb-3 shadow-sm">
    <span class="list-group-item list-group-item-dark fw-semibold">ประเภทสินค้า</span>
    <a href="index.php"
       class="list-group-item list-group-item-action d-flex justify-content-between align-items-center <?php echo ($currentPage === 'index.php' && $currentTypeId === 0 && empty($_GET['q'])) ? 'active' : ''; ?>">
        <span>สินค้าทั้งหมด</span>
        <span class="badge rounded-pill <?php echo ($currentPage === 'index.php' && $currentTypeId === 0 && empty($_GET['q'])) ? 'bg-light text-primary' : 'bg-secondary'; ?>">
            <?php echo $totalAll; ?>
        </span>
    </a>

    <?php if ($sidebarTypes): ?>
        <?php while ($tRow = mysqli_fetch_assoc($sidebarTypes)): ?>
            <?php $isActive = ($currentTypeId === (int)$tRow['type_id']); ?>
            <a href="index.php?type_id=<?php echo (int)$tRow['type_id']; ?>"
               class="list-group-item list-group-item-action d-flex justify-content-between align-items-center <?php echo $isActive ? 'active' : ''; ?>">
                <span><?php echo htmlspecialchars($tRow['type_name'], ENT_QUOTES, 'UTF-8'); ?></span>
                <span class="badge rounded-pill <?php echo $isActive ? 'bg-light text-primary' : 'bg-secondary'; ?>">
                    <?php echo (int)$tRow['total_items']; ?>
                </span>
            </a>
        <?php endwhile; ?>
    <?php endif; ?>
</div>

<!-- เรียงลำดับสินค้า -->
<div class="list-group shadow-sm">
    <span class="list-group-item list-group-item-dark fw-semibold">เรียงลำดับตาม</span>
    <a href="<?php echo htmlspecialchars($urlNewest, ENT_QUOTES, 'UTF-8'); ?>"
       class="list-group-item list-group-item-action <?php echo ($currentPage === 'index.php' && $currentSort === 'newest') ? 'active' : ''; ?>">
        มาใหม่ล่าสุด
    </a>
    <a href="<?php echo htmlspecialchars($urlPriceAsc, ENT_QUOTES, 'UTF-8'); ?>"
       class="list-group-item list-group-item-action <?php echo ($currentPage === 'index.php' && $currentSort === 'price_asc') ? 'active' : ''; ?>">
        ราคา: ต่ำ &rarr; สูง
    </a>
    <a href="<?php echo htmlspecialchars($urlPriceDesc, ENT_QUOTES, 'UTF-8'); ?>"
       class="list-group-item list-group-item-action <?php echo ($currentPage === 'index.php' && $currentSort === 'price_desc') ? 'active' : ''; ?>">
        ราคา: สูง &rarr; ต่ำ
    </a>
</div>