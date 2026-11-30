<?php
session_start();
if (isset($_SESSION['level'])) {
    header("Location: " . ($_SESSION['level'] === 'admin' ? 'admin.php' : 'index.php'));
    exit();
}

include('head.php');
$showBanner = false;
$showSearch = false;
?>
<body>
    <div class="container bg-light min-vh-100 pb-4">
        <?php include('navbar.php'); ?>

        <div class="row justify-content-center mt-5">
            <div class="col-md-6 col-lg-5 p-4 rounded shadow-sm bg-white">
                <main class="form-signin">
                    <form name="formregister" action="code_register.php" method="POST" id="registerForm">
                        <h1 class="h3 mb-4 fw-normal text-center">สมัครสมาชิก</h1>

                        <div class="form-floating mb-3">
                            <input type="text" name="name" id="regName" class="form-control" required placeholder="ชื่อ-นามสกุล">
                            <label for="regName">ชื่อที่แสดง / ชื่อ-นามสกุล</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input type="text" name="username" id="regUsername" class="form-control" required minlength="4" maxlength="50" pattern="[a-zA-Z0-9_]+" placeholder="Username">
                            <label for="regUsername">ชื่อผู้ใช้ (ภาษาอังกฤษหรือตัวเลข 4 ตัวขึ้นไป)</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input type="password" name="password" id="regPassword" class="form-control" required minlength="6" placeholder="Password">
                            <label for="regPassword">รหัสผ่าน (6 ตัวอักษรขึ้นไป)</label>
                        </div>

                        <div class="form-floating mb-4">
                            <input type="password" name="confirm_password" id="regConfirmPassword" class="form-control" required minlength="6" placeholder="Confirm Password">
                            <label for="regConfirmPassword">ยืนยันรหัสผ่าน</label>
                        </div>

                        <button class="w-100 btn btn-lg btn-success" type="submit">สมัครสมาชิก</button>

                        <div class="text-center mt-3">
                            <small class="text-muted">มีบัญชีอยู่แล้ว? <a href="login.php" class="text-decoration-none">เข้าสู่ระบบที่นี่</a></small>
                        </div>
                    </form>
                </main>
            </div>
        </div>
    </div>
</body>