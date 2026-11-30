<?php
session_start();
include_once('connectDB.php');
include('head.php');

$showBanner = false;
$showSearch = false;
?>
<body>
    <div class="container bg-light min-vh-100 pb-5">
        <?php include('navbar.php'); ?>

        <div class="row justify-content-center mt-4">
            <div class="col-lg-10">

                <!-- ส่วนแนะนำเว็บไซต์ -->
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body p-4 p-md-5 text-center">
                        <span class="badge bg-primary mb-2">Web Application Project</span>
                        <h2 class="fw-bold mb-3">เกี่ยวกับ อัมบัสสิงห์ออนไลน์</h2>
                        <p class="text-muted mb-0 mx-auto" style="max-width: 720px;">
                            เว็บแอปพลิเคชันร้านค้าออนไลน์ที่พัฒนาขึ้นเพื่อจำลองการทำงานของระบบ E-Commerce ตั้งแต่ส่วน Frontend ไปจนถึงส่วน Backend แบบเรียลไทม์ผ่านฐานข้อมูล MySQL
                        </p>
                    </div>
                </div>

                <!-- ฟีเจอร์หลักของระบบ -->
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <div class="card h-100 shadow-sm border-0">
                            <div class="card-body p-4">
                                <h5 class="fw-bold text-primary mb-3">ระบบหน้าบ้าน (Frontend)</h5>
                                <ul class="list-unstyled mb-0">
                                    <li class="mb-2">&bull; <strong>แสดงสินค้าและรายละเอียด:</strong> แสดงรายการสินค้าพร้อมแบนเนอร์สไลด์และหน้ารายละเอียดสินค้า พร้อมกับการซูมดูภาพสินค้า</li>
                                    <li class="mb-2">&bull; <strong>กรองหมวดหมู่อัตโนมัติ:</strong> ดึงประเภทสินค้าและนับจำนวนสินค้าในแต่ละหมวดจากฐานข้อมูล</li>
                                    <li class="mb-2">&bull; <strong>ค้นหาและเรียงลำดับ:</strong> ค้นหาจากชื่อสินค้าหรือประเภท และเรียงลำดับตามสินค้ามาใหม่หรือช่วงราคาได้</li>
                                    <li>&bull; <strong>ระบบสมาชิก:</strong> รองรับการสมัครสมาชิกและเข้าสู่ระบบแยกสิทธิ์การใช้งานอย่างชัดเจน</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card h-100 shadow-sm border-0">
                            <div class="card-body p-4">
                                <h5 class="fw-bold text-success mb-3">ระบบหลังบ้านและความปลอดภัย (Backend & Security)</h5>
                                <ul class="list-unstyled mb-0">
                                    <li class="mb-2">&bull; <strong>จัดการข้อมูลแบบ CRUD:</strong> เพิ่ม แก้ไข และลบข้อมูลสินค้าและประเภทสินค้าได้ครบวงจร พร้อมตรวจสอบข้อมูลก่อนลบหมวดหมู่</li>
                                    <li class="mb-2">&bull; <strong>จัดการไฟล์รูปภาพ:</strong> ตรวจสอบชนิดไฟล์ภาพ ตั้งชื่อไฟล์อัตโนมัติไม่ให้ซ้ำ และลบไฟล์ภาพเก่าอัตโนมัติเมื่อมีการแก้ไขหรือลบสินค้า</li>
                                    <li class="mb-2">&bull; <strong>ความปลอดภัยฐานข้อมูล:</strong> ใช้ Prepared Statement เพื่อป้องกัน SQL Injection และใช้โค้ด <code>htmlspecialchars()</code> เพื่อป้องกันช่องโหว่ด้านความปลอดภัยของเว็บไซต์นี้ (XSS)</li>
                                    <li>&bull; <strong>การยืนยันตัวตน:</strong> เข้ารหัสผ่านด้วยโค้ด <code>password_hash()</code> และควบคุมสิทธิ์ด้วย Session (Admin / Member)</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- เทคโนโลยีที่ใช้พัฒนา + ข้อมูลผู้พัฒนา -->
                <div class="row g-4">
                    <div class="col-md-7">
                        <div class="card h-100 shadow-sm border-0">
                            <div class="card-body p-4">
                                <h5 class="fw-bold mb-3">เทคโนโลยีที่ใช้พัฒนา (Tech Stack)</h5>
                                <div class="d-flex flex-wrap gap-2">
                                    <span class="badge bg-dark px-3 py-2">PHP</span>
                                    <span class="badge bg-primary px-3 py-2">MySQL / MariaDB</span>
                                    <span class="badge bg-info text-dark px-3 py-2">Bootstrap 5</span>
                                    <span class="badge bg-secondary px-3 py-2">HTML / CSS</span>
                                    <span class="badge bg-success px-3 py-2">Prepared Statements</span>
                                    <span class="badge bg-warning text-dark px-3 py-2">Session &amp; Bcrypt Auth</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-5">
                        <div class="card h-100 shadow-sm border-0">
                            <div class="card-body p-4 d-flex flex-column justify-content-between">
                                <div>
                                    <h5 class="fw-bold mb-2">ผู้พัฒนาโปรเจกต์</h5>
                                    <p class="mb-1"><strong>นายนนทพัทธ์ เทียมธรรม</strong></p>
                                </div>
                                <div>
                                    <a href="index.php" class="btn btn-primary btn-sm">&larr; กลับไปเลือกชมสินค้า</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</body>