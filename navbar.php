<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$navCurrentPage = basename($_SERVER['PHP_SELF']);
$navLevel       = $_SESSION['level'] ?? '';
$navName        = $_SESSION['name']  ?? '';
?>

<?php if (!empty($showBanner)): ?>
<div class="col-lg-12 m-auto">
    <div id="carouselExampleSlidesOnly" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="image/banner1.png" class="d-block w-100" style="height: auto;" alt="Banner 1">
            </div>
            <div class="carousel-item">
                <img src="image/banner2.png" class="d-block w-100" style="height: auto;" alt="Banner 2">
            </div>
            <div class="carousel-item">
                <img src="image/banner3.png" class="d-block w-100" style="height: auto;" alt="Banner 3">
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="index.php">อัมบัสสิงห์ออนไลน์</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMain">
            <!-- เมนูฝั่งซ้าย -->
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?php echo ($navCurrentPage === 'index.php') ? 'active' : ''; ?>" href="index.php">หน้าแรก</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($navCurrentPage === 'about.php') ? 'active' : ''; ?>" href="about.php">เกี่ยวกับ</a>
                </li>

                <?php if ($navLevel === 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($navCurrentPage === 'admin.php') ? 'active' : ''; ?>" href="admin.php">หน้าผู้ดูแล</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($navCurrentPage === 'product.php') ? 'active' : ''; ?>" href="product.php">จัดการสินค้า</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($navCurrentPage === 'type.php') ? 'active' : ''; ?>" href="type.php">จัดการประเภท</a>
                    </li>
                <?php endif; ?>
            </ul>

            <!-- ช่องค้นหา -->
            <?php if (!empty($showSearch)): ?>
            <form class="d-flex align-items-center me-lg-3 my-2 my-lg-0" role="search" action="index.php" method="GET">
                <input class="form-control form-control-sm me-2" type="search" name="q"
                    value="<?php echo htmlspecialchars($_GET['q'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                    placeholder="ค้นหาสินค้า" aria-label="Search">
                <button class="btn btn-light btn-sm text-nowrap" type="submit">ค้นหา</button>
            </form>
            <?php endif; ?>

            <!-- ปุ่มบัญชีผู้ใช้ -->
            <div class="d-flex align-items-center gap-2 mt-2 mt-lg-0">
                <?php if ($navLevel !== ''): ?>
                    <span class="navbar-text text-white small me-1">
                        สวัสดี, <strong><?php echo htmlspecialchars($navName, ENT_QUOTES, 'UTF-8'); ?></strong>
                        <?php if ($navLevel === 'admin'): ?>
                            <span class="badge bg-warning text-dark ms-1">Admin</span>
                        <?php endif; ?>
                    </span>
                    <a href="logout.php" class="btn btn-outline-light btn-sm">ออกจากระบบ</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-outline-light btn-sm">เข้าสู่ระบบ</a>
                    <a href="register.php" class="btn btn-light btn-sm text-primary fw-semibold">สมัครสมาชิก</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>