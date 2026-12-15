<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>岡南塑膠發泡有限公司</title>
    <link rel="shortcut icon" href="images/favicon.ico" type="image/x-icon">
    <!-- CSS文件載入 -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/style.css">
    <!-- js文件載入 -->
    <!-- <script src="js/bootstrap.bundle.min.js"></script> -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <!-- header/start -->
    <div class="container">
        <nav class="navbar navbar-expand-lg navbar-light bg-white">
            <a class="navbar-brand" href="index.html">
                <img src="images/logo.png" alt="logo">
            </a>
            <button class="navbar-toggler" type="button"  data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"  aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page"  href="index.html">首頁</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.html">關於岡南</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="shop.html">產品商城</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="job.html">人力資源</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="cantact.html">聯絡我們</a>
                    </li>
                </ul>
                 <?php
                    if(isset($_SESSION['message'])){
                        echo '<div class="alert alert-success">'.$_SESSION['message'].'</div>';
                        unset($_SESSION['message']);
                     }
                ?>
                <ul class="list-unstyled list-inline ms-auto mt-2 mt-lg-0 mb-lg-0 shop-menu">
                      <?php if(isset($_SESSION['loggedInStatus'])) : ?>

                        <li class="list-inline-item"><a href="logout.php">登出</a></li>

                      <?php else: ?>

                        <li class="list-inline-item"><a href="login.php">登入</a></li>

                      <?php endif; ?>
                    
                    <li class="list-inline-item"><a href="cart.html">購物車</a></li>
                    <li class="list-inline-item"><a href="checkout.html">結帳</a></li>
                </ul>
            </div>
        </nav>
    </div>
    <!-- header/end -->
    <!-- 廣告/start -->
    <section class="banners">
        <div id="carouselBanner" class="carousel slide" data-bs-ride="carousel">
            <ol class="carousel-indicators">
                <li data-bs-target="#carouselBanner" data-bs-slide-to="0" class="active"></li>
                <li data-bs-target="#carouselBanner" data-bs-slide-to="1"></li>
            </ol>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="images/slider_1.jpg" class="d-block w-100" alt="First slide">
                    <div class="carousel-caption d-none d-md-block text-dark">
                        <h3>EVA 發泡板</h3>
                        <p>依國際標準 Pantone 標準色卡之色號來製作</p>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="images/slider_2.jpg" class="d-block w-100" alt="Second slide">
                    <div class="carousel-caption d-none d-md-block">
                        <h3>廠房設備</h3>
                        <p>高專業的製造能</p>
                    </div>
                </div>
            </div>
            <a class="carousel-control-prev" href="#carouselBanner" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </a>
            <a class="carousel-control-next" href="#carouselBanner" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </a>
        </div>
    </section>
    <!-- 廣告/end -->
    <!-- 產品分類/start -->
    <section class="container mt-5">
        <h2>產品分類</h2>
        <p>登山拐杖握把與人體工學專用握把，也生產EVA 發泡握把/ 軟木握把、尼龍帶及相關配件，特殊設計及客製尺寸歡迎來信來電詢問。</p>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4 product-categories">
            <div class="col">
                <a href="shop.html" class="card">
                    <img src="images/services_1.jpg" class="card-img-top" alt="登山拐杖握把">
                    <div class="card-body bg-dark">
                        <h4 class="mb-0 text-white text-center">登山拐杖握把</h4>
                    </div>
                </a>
            </div>
            <div class="col">
                <a href="shop.html" class="card">
                    <img src="images/services_2.jpg" class="card-img-top" alt="登山拐杖組合樣式">
                    <div class="card-body bg-dark">
                        <h4 class="mb-0 text-white text-center">登山拐杖組合樣式</h4>
                    </div>
                </a>
            </div>
            <div class="col">
                <a href="shop.html" class="card">
                    <img src="images/services_3.jpg" class="card-img-top" alt="發泡套管">
                    <div class="card-body bg-dark">
                        <h4 class="mb-0 text-white text-center">發泡套管</h4>
                    </div>
                </a>
            </div>
            <div class="col">
                <a href="shop.html" class="card">
                    <img src="images/services_4.jpg" class="card-img-top" alt="發泡板">
                    <div class="card-body bg-dark">
                        <h4 class="mb-0 text-white text-center">發泡板</h4>
                    </div>
                </a>
            </div>
        </div>
    </section>
    <!-- 產品分類/end -->
    <!-- 熱門產品/start -->
    <section class="container mt-5">
        <div class="row">
            <div class="mb-2">
                <h2>熱門產品</h2>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="card mb-3">
                    <img class="card-img-top" src="images/product/eva_1.jpg" alt="LTG-BY-0001">
                    <div class="card-body">
                        <h4 class="card-title">LTG-BY-0001</h4>
                        <p class="card-text">專利樣式雙色登山拐杖握把，EVA 發泡材質</p>
                        <h5 class="card-text text-danger">
                            <small class="text-secondary me-2">
                                <del>NT$&nbsp;600</del>
                            </small>
                            NT$&nbsp;500
                        </h5>
                        <div class="d-grid gap-2">
                            <a href="product.html" class="btn btn-outline-secondary">查看商品</a>
                            <a href="cart.html" class="btn btn-outline-primary">加入購物車</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="card mb-3">
                    <img class="card-img-top" src="images/product/eva_2.jpg" alt="TG-B-0001">
                    <div class="card-body">
                        <h4 class="card-title">TG-B-0001</h4>
                        <p class="card-text">登山拐杖握把，EVA發泡材質</p>
                        <h5 class="card-text text-danger">NT$&nbsp;500</h5>
                        <div class="d-grid gap-2">
                            <a href="product.html" class="btn btn-outline-secondary">查看商品</a>
                            <a href="cart.html" class="btn btn-outline-primary">加入購物車</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="card mb-3">
                    <img class="card-img-top" src="images/product/eva_3.jpg" alt="LTG-B-0001">
                    <div class="card-body">
                        <h4 class="card-title">LTG-B-0001</h4>
                        <p class="card-text">登山拐杖握把，EVA發泡材質</p>
                        <h5 class="card-text text-danger">NT$&nbsp;500</h5>
                        <div class="d-grid gap-2">
                            <a href="product.html" class="btn btn-outline-secondary">查看商品</a>
                            <a href="cart.html" class="btn btn-outline-primary">加入購物車</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="card mb-3">
                    <img class="card-img-top" src="images/product/eva_4.jpg" alt="G-B-0001">
                    <div class="card-body">
                        <h4 class="card-title">G-B-0001</h4>
                        <p class="card-text">登山拐杖握把，EVA發泡材質</p>
                        <h5 class="card-text text-danger">NT$&nbsp;500</h5>
                        <div class="d-grid gap-2">
                            <a href="product.html" class="btn btn-outline-secondary">查看商品</a>
                            <a href="cart.html" class="btn btn-outline-primary">加入購物車</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="card mb-3">
                    <img class="card-img-top" src="images/product/eva_5.jpg" alt="G-B-0002">
                    <div class="card-body">
                        <h4 class="card-title">G-B-0002</h4>
                        <p class="card-text">登山拐杖握把，EVA發泡材質</p>
                        <h5 class="card-text text-danger">NT$&nbsp;500</h5>
                        <div class="d-grid gap-2">
                            <a href="product.html" class="btn btn-outline-secondary">查看商品</a>
                            <a href="cart.html" class="btn btn-outline-primary">加入購物車</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="card mb-3">
                    <img class="card-img-top" src="images/product/eva_6.jpg" alt="TU-BY-0001">
                    <div class="card-body">
                        <h4 class="card-title">TU-BY-0001</h4>
                        <p class="card-text">專利樣式雙色EVA發泡套管</p>
                        <h5 class="card-text text-danger">NT$&nbsp;500</h5>
                        <div class="d-grid gap-2">
                            <a href="product.html" class="btn btn-outline-secondary">查看商品</a>
                            <a href="cart.html" class="btn btn-outline-primary">加入購物車</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="card mb-3">
                    <img class="card-img-top" src="images/product/eva_7.jpg" alt="MG-GO-0002">
                    <div class="card-body">
                        <h4 class="card-title">MG-GO-0002</h4>
                        <p class="card-text">客製化雙色登山拐杖握把，EVA發泡材質</p>
                        <h5 class="card-text text-danger">NT$&nbsp;500</h5>
                        <div class="d-grid gap-2">
                            <a href="product.html" class="btn btn-outline-secondary">查看商品</a>
                            <a href="cart.html" class="btn btn-outline-primary">加入購物車</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="card mb-3">
                    <img class="card-img-top" src="images/product/eva_8.jpg" alt="LG-GP-0001">
                    <div class="card-body">
                        <h4 class="card-title">LG-GP-0001</h4>
                        <p class="card-text">客製化雙色登山拐杖握把，EVA發泡材質</p>
                        <h5 class="card-text text-danger">NT$&nbsp;500</h5>
                        <div class="d-grid gap-2">
                            <a href="product.html" class="btn btn-outline-secondary">查看商品</a>
                            <a href="cart.html" class="btn btn-outline-primary">加入購物車</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- 熱門產品/end -->
    <!-- 關於岡南/start -->
    <section class="container mt-5">
        <h2>關於岡南</h2>
        <p>本公司創立於西元1980年，前身為岡南木業有限公司，期間經營各種內外銷高品質木製家具及木製品加工製造項目。後期因台灣家具木業外移至大陸地區生產製造，本公司基於社會責任並根留台灣力拼轉型，並於西元2003年轉型開發EVA材質之登山拐杖握把產品，並提供世界各大廠代工製造服務，因業務發展需要，公司於西元2014年變更為岡南塑膠發泡有限公司。我們將竭盡心力繼續以優良的服務及專業的技術及高度的品質來提供您最滿意的產品。歡迎您來電或來信與我們聯絡</p>
    </section>
    <!-- 關於岡南/end -->
    <!-- google map/start -->
    <section class="mt-5">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1519.9210201476349!2d121.5629219388475!3d25.034013564756883!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3442abb6da80a7ad%3A0xacc4d11dc963103c!2z5Y-w5YyXMTAx!5e0!3m2!1szh-TW!2stw!4v1657340850600!5m2!1szh-TW!2stw" class="map"></iframe>
    </section>
    <!-- google map/end -->
    <!-- 頁腳/start -->
    <footer class="bg-dark">
        <div class="container pt-3 pt-md-5">
            <div class="row">
                <!-- 選單連結/start -->
                <div class="col-md-6 mb-3">
                    <ul class="footer-menu">
                        <li><a href="index.html">首頁</a></li>
                        <li><a href="about.html">關於岡南</a></li>
                        <li><a href="product.html">產品商城</a></li>
                        <li><a href="job.html">人力資源</a></li>
                        <li><a href="contact.html">連路我們</a></li>
                        <li><a href="login.html">登入</a></li>
                        <li><a href="cart.html">購物車</a></li>
                        <li><a href="checkout.html">結帳</a></li>
                    </ul>
                </div>
                <!-- 選單連結/end -->
                <!-- 訂閱/start -->
                <div class="col-md-6 mb-3">
                    <h6 class="text-white">留下 E-mail，訂閱岡南塑膠發泡，可搶先獲得最新的資訊喔！</h6>
                    <form action="">
                        <input type="email" class="form-control mt-3 mb-2" placeholder="請輸入e-mail">
                        <button type="submit" class="btn btn-primary float-end send-btn">傳送</button>
                    </form>
                </div>
                <!-- 訂閱/end -->
                <!-- 版權所有/start -->
                <div class="mt-3">
                    <p class="text-white text-center">(c) Copyrights 2022 岡南塑膠發泡.</p>
                </div>
                <!-- 版權所有/end -->
            </div>
    
        </div>
    </footer>
    <!-- 頁腳/end -->
</body>

</html>
