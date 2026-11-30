<?php
session_start();
include('connectDB.php');

$p_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = mysqli_prepare($conn, "
    SELECT p.*, t.type_name
    FROM product AS p
    INNER JOIN product_type AS t ON p.type_id = t.type_id
    WHERE p.p_id = ?
    LIMIT 1
");
mysqli_stmt_bind_param($stmt, "i", $p_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);

include('head.php');
$showBanner = true;
$showSearch = true;
?>
<body>
    <div class="container bg-light min-vh-100 pb-4">
        <?php include('navbar.php'); ?>

        <div class="row mt-3">
            <div class="col-md-2">
                <?php include('sidebar.php'); ?>
            </div>

            <div class="col-md-10">
                <div class="card shadow-sm mt-2">
                    <div class="card-body">
                        <?php if ($row): ?>
                            <div class="row align-items-center g-4">
                                <div class="col-md-6 text-center">
                                    <?php if (!empty($row['p_img'])): ?>
                                        <div class="zoom d-flex align-items-center justify-content-center">
                                            <img src="p_img/<?php echo htmlspecialchars($row['p_img'], ENT_QUOTES, 'UTF-8'); ?>"
                                                 class="img-fluid rounded"
                                                 style="max-height: 100%; object-fit: contain;"
                                                 alt="<?php echo htmlspecialchars($row['p_name'], ENT_QUOTES, 'UTF-8'); ?>">
                                        </div>
                                    <?php else: ?>
                                        <div class="p-5 bg-secondary-subtle text-muted rounded">ไม่มีรูปภาพสินค้า</div>
                                    <?php endif; ?>
                                </div>

                                <div class="col-md-6">
                                    <h4 class="fw-bold mb-3"><?php echo htmlspecialchars($row['p_name'], ENT_QUOTES, 'UTF-8'); ?></h4>
                                    <p class="mb-2">
                                        <span class="badge bg-secondary"><?php echo htmlspecialchars($row['type_name'], ENT_QUOTES, 'UTF-8'); ?></span>
                                    </p>
                                    <p class="fs-5 mb-2">
                                        ราคา <span class="text-danger fw-bold"><?php echo number_format((float)$row['p_price'], 2); ?></span> บาท
                                    </p>
                                    <p class="text-muted mb-3">
                                        คงเหลือ: <?php echo (int)$row['p_stock']; ?> ชิ้น
                                    </p>
                                    <hr>
                                    <p><?php echo nl2br(htmlspecialchars($row['p_detail'], ENT_QUOTES, 'UTF-8')); ?></p>
                                    <a href="index.php" class="btn btn-outline-primary mt-3">กลับหน้ารายการสินค้า</a>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-warning text-center mb-0">
                                ไม่พบข้อมูลสินค้าที่ต้องการ
                                <div class="mt-3">
                                    <a href="index.php" class="btn btn-primary btn-sm">กลับหน้าแรก</a>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>