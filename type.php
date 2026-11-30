<?php
session_start();
include_once('connectDB.php');

if (!isset($_SESSION['level']) || $_SESSION['level'] !== 'admin') {
    header("Location: logout.php");
    exit();
}

$name = $_SESSION['name'] ?? '';
$act  = $_GET['act'] ?? '';

include('head.php');
$showBanner = false;
$showSearch = false;
?>
<body>
    <div class="container bg-light min-vh-100 pb-4">
        <?php include('navbar.php'); ?>

        <div class="row mt-3">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <a href="admin.php" class="btn btn-outline-secondary btn-sm">&larr; กลับหน้าผู้ดูแลระบบ</a>
                    </div>
                    <div class="text-end">
                        คุณ <strong><?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?></strong> | จัดการข้อมูลประเภทสินค้า
                    </div>
                </div>

                <div class="card shadow-sm">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">จัดการข้อมูลประเภทสินค้า</h5>
                        <?php if ($act === ''): ?>
                            <a href="type.php?act=add" class="btn btn-info btn-sm text-white">+ เพิ่มประเภทสินค้า</a>
                        <?php else: ?>
                            <a href="type.php" class="btn btn-secondary btn-sm">ดูรายการประเภทสินค้าทั้งหมด</a>
                        <?php endif; ?>
                    </div>
                    <div class="card-body">
                        <?php
                        if ($act === 'add') {
                            include('type_form_add.php');
                        } elseif ($act === 'edit') {
                            include('type_form_edit.php');
                        } else {
                            include('type_list.php');
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>