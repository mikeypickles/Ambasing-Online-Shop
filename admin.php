<?php
session_start();
include('connectDB.php');

$ID    = $_SESSION['ID']    ?? '';
$name  = $_SESSION['name']  ?? '';
$level = $_SESSION['level'] ?? '';

if ($level !== 'admin') {
    header("Location: logout.php");
    exit();
}

include('head.php');
$showBanner = false;
$showSearch = false;
?>
<body>
    <div class="container bg-light min-vh-100 pb-4">
        <?php include('navbar.php'); ?>

        <div class="row mt-3">
            <div class="col-12">
                <div class="card shadow-sm mt-2">
                    <div class="card-body text-center">
                        <p class="fs-5 mb-4">
                            สวัสดีคุณ <strong><?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?></strong>
                            &nbsp;|&nbsp;
                            สถานะ: <span class="badge bg-primary"><?php echo htmlspecialchars($level, ENT_QUOTES, 'UTF-8'); ?></span>
                        </p>
                        <div class="d-grid gap-3 col-md-6 mx-auto">
                            <button type="button" class="btn btn-secondary" disabled>จัดการข้อมูลหลัก</button>
                            <a class="btn btn-outline-success" href="type.php" role="button">ข้อมูลประเภทสินค้า</a>
                            <a class="btn btn-outline-warning" href="product.php" role="button">ข้อมูลสินค้า</a>
                            <a class="btn btn-danger mt-2" href="logout.php" role="button">ออกจากระบบ</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>