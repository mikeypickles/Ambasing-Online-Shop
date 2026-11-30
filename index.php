<?php
session_start();
include_once('connectDB.php');
include('head.php');

$showBanner = true;
$showSearch = true;
$q          = trim($_GET['q'] ?? '');
$type_id    = isset($_GET['type_id']) ? (int)$_GET['type_id'] : 0;
?>
<body>
    <div class="container bg-light min-vh-100 pb-4">
        <?php include('navbar.php'); ?>

        <div class="row mt-3">
            <div class="col-md-2">
                <?php include('sidebar.php'); ?>
            </div>

            <div class="col-md-10">
                <div class="container mt-2">
                    <div class="row g-3">
                        <?php
                        if ($q !== '') {
                            include('show_product_q.php');
                        } else {
                            include('show_product.php');
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>