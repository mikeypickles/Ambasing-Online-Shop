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
            <div class="col-md-6 col-lg-4 p-4 rounded shadow-sm bg-white text-center">
                <main class="form-signin">
                    <form name="formlogin" action="code_login.php" method="POST" id="user">
                        <h1 class="h3 mb-4 fw-normal">เข้าสู่ระบบ</h1>
                        <div class="form-floating mb-3">
                            <input type="text" name="username" id="floatingInput" class="form-control" required placeholder="Username">
                            <label for="floatingInput">ชื่อผู้ใช้</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="password" name="password" id="floatingPassword" class="form-control" required placeholder="Password">
                            <label for="floatingPassword">รหัสผ่าน</label>
                        </div>
                        <button class="w-100 btn btn-lg btn-primary" type="submit">เข้าสู่ระบบ</button>

                        <div class="mt-3">
                            <small class="text-muted">ยังไม่มีบัญชี? <a href="register.php" class="text-decoration-none">สมัครสมาชิก</a></small>
                        </div>
                    </form>
                </main>
            </div>
        </div>
    </div>
</body>