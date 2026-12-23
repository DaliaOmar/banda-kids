<?php
$headerPage = basename($_SERVER['PHP_SELF'] ?? '');
$headerCategory = strtolower(trim($_GET['category'] ?? ''));
function header_nav_active($page, $category = '') {
    global $headerPage, $headerCategory;
    if ($headerPage !== $page) return '';
    if ($category !== '') return $headerCategory === $category ? 'active-menu' : '';
    if ($page === 'index.php') return ($headerCategory === '' || $headerCategory === 'all') ? 'active-menu' : '';
    return 'active-menu';
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
	<title>Banda Kids</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes">
	<meta name="theme-color" content="#6c7ae0">
	<meta name="description" content="متجر باندا كيدز لملابس الأطفال - أجود الملابس للبنات والأولاد">
	
	<!--===============================================================================================-->
	<link rel="icon" type="image/png" href="images/icons/logo-01.png" />
	<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/bootstrap/css/bootstrap.min.css">
	<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="fonts/font-awesome-4.7.0/css/font-awesome.min.css">
	<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="fonts/iconic/css/material-design-iconic-font.min.css">
	<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="fonts/linearicons-v1.0.0/icon-font.min.css">
	<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/animate/animate.css">
	<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/css-hamburgers/hamburgers.min.css">
	<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/animsition/css/animsition.min.css">
	<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/select2/select2.min.css">
	<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/daterangepicker/daterangepicker.css">
	<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/slick/slick.css">
	<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/MagnificPopup/magnific-popup.css">
	<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/perfect-scrollbar/perfect-scrollbar.css">
	<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css"/>
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css"/>

	<link rel="stylesheet" type="text/css" href="css/util.css">
	<link rel="stylesheet" type="text/css" href="css/main.css">
	
	<link rel="stylesheet" type="text/css" href="css/cart-styles.css">
	<link rel="stylesheet" type="text/css" href="css/banda-kids-refresh.css?v=5">
	<!--===============================================================================================-->
	
	
</head>

<body class="animsition">

	<!-- Header -->
	<header class="header-v2">
		<!-- Header desktop -->
		<div class="container-menu-desktop">

			<!-- Topbar -->
			<div class="top-bar">
				<div class="content-topbar flex-sb-m h-full container">
					<div class="left-top-bar">
							التوصيل حسب المنطقة وشركة التوصيل
					</div>

					<div class="right-top-bar flex-w h-full">
						<a href="#" class="flex-c-m trans-04 p-lr-25 js-language" data-language="ar">AR</a>
						<a href="#" class="flex-c-m trans-04 p-lr-25 js-language" data-language="en">EN</a>
					</div>
				</div>
			</div>

			<div class="wrap-menu-desktop">
				<nav class="limiter-menu-desktop container">

					<!-- Logo -->
					<a href="index.php" class="logo">
						<img src="images/icons/logo-01.png" alt="Banda Kids Logo">
					</a>

					<!-- Menu desktop -->
					<div class="menu-desktop">
						<ul class="main-menu">
							<li class="<?php echo header_nav_active('index.php'); ?>"><a href="index.php">الرئيسية</a></li>
							<li class="<?php echo header_nav_active('index.php', 'girl'); ?>"><a href="index.php?category=girl#product-section">ملابس بناتي</a></li>
							<li class="<?php echo header_nav_active('index.php', 'boy'); ?>"><a href="index.php?category=boy#product-section">ملابس ولادي</a></li>
							<li class="<?php echo header_nav_active('index.php', 'accessories'); ?>"><a href="index.php?category=accessories#product-section">اكسسوارات</a></li>
							<li class="<?php echo header_nav_active('index.php', 'mugs'); ?>"><a href="index.php?category=mugs#product-section">أكواب</a></li>
							<li class="<?php echo header_nav_active('index.php', 'toys'); ?>"><a href="index.php?category=toys#product-section">دباديب</a></li>
							<li class="<?php echo header_nav_active('index.php', 'scarf'); ?>"><a href="index.php?category=scarf#product-section">شالات</a></li>
							<li class="<?php echo header_nav_active('about.php'); ?>"><a href="./about.php" style="cursor:pointer">من نحن</a></li>
							<li class="<?php echo header_nav_active('contact.php'); ?>"><a href="./contact.php" style="cursor:pointer">تواصل معنا</a></li>
						</ul>
					</div>

					<!-- Icons (search + cart) -->
					<div class="wrap-icon-header flex-w flex-r-m">
						<div class="icon-header-item cl2 hov-cl3 trans-04 p-l-22 p-r-11 js-show-modal-search">
							<i class="zmdi zmdi-search"></i>
						</div>

						<div class="icon-header-item cl2 hov-cl1 trans-04 p-l-22 p-r-11 icon-header-noti js-show-cart" data-notify="0">
							<i class="zmdi zmdi-shopping-cart"></i>
						</div>
					</div>

				</nav>
			</div>
		</div>

		<!-- Header Mobile -->
		<div class="wrap-header-mobile">

			<!-- Logo mobile -->
			<div class="logo-mobile">
				<a href="index.php"><img src="images/icons/logo-01.png" alt="Banda Kids Logo"></a>
			</div>

			<!-- Icons mobile -->
			<div class="wrap-icon-header flex-w flex-r-m m-r-15">
				<div class="icon-header-item cl2 hov-cl3 trans-04 p-r-11 js-show-modal-search">
					<i class="zmdi zmdi-search"></i>
				</div>

				<div class="icon-header-item cl2 hov-cl3 trans-04 p-r-11 p-l-10 icon-header-noti js-show-cart" data-notify="0">
					<i class="zmdi zmdi-shopping-cart"></i>
				</div>
			</div>

			<!-- Menu button -->
			<div class="btn-show-menu-mobile hamburger hamburger--squeeze">
				<span class="hamburger-box">
					<span class="hamburger-inner"></span>
				</span>
			</div>

		</div>

		<!-- Mobile menu -->
		<div class="menu-mobile">
			<ul class="topbar-mobile">
				<li>
					<div class="left-top-bar">
									التوصيل حسب المنطقة وشركة التوصيل
					</div>
				</li>
				<li>
					<div class="right-top-bar flex-w h-full">
					<a href="#" class="flex-c-m trans-04 p-lr-25 js-language" data-language="ar">AR</a>
					<a href="#" class="flex-c-m trans-04 p-lr-25 js-language" data-language="en">EN</a>
					</div>
				</li>
			</ul>
			<ul class="main-menu-m">
				<li class="<?php echo header_nav_active('index.php'); ?>"><a href="index.php">الرئيسية</a></li>
				<li class="<?php echo header_nav_active('index.php', 'girl'); ?>"><a href="index.php?category=girl#product-section">ملابس بناتي</a></li>
				<li class="<?php echo header_nav_active('index.php', 'boy'); ?>"><a href="index.php?category=boy#product-section">ملابس ولادي</a></li>
				<li class="<?php echo header_nav_active('index.php', 'accessories'); ?>"><a href="index.php?category=accessories#product-section">اكسسوارات</a></li>
				<li class="<?php echo header_nav_active('index.php', 'mugs'); ?>"><a href="index.php?category=mugs#product-section">أكواب</a></li>
				<li class="<?php echo header_nav_active('index.php', 'toys'); ?>"><a href="index.php?category=toys#product-section">دباديب</a></li>
				<li class="<?php echo header_nav_active('index.php', 'scarf'); ?>"><a href="index.php?category=scarf#product-section">شالات</a></li>
				<li class="<?php echo header_nav_active('about.php'); ?>"><a href="./about.php" style="cursor:pointer">من نحن</a></li>
				<li class="<?php echo header_nav_active('contact.php'); ?>"><a href="./contact.php" style="cursor:pointer">تواصل معنا</a></li>
			</ul>
		</div>

		<!-- Search Modal -->
		<div class="modal-search-header flex-c-m trans-04 js-hide-modal-search">
			<div class="container-search-header">
				<button class="flex-c-m btn-hide-modal-search trans-04 js-hide-modal-search">
					<img src="images/icons/icon-close2.png" alt="close">
				</button>

				<form class="wrap-search-header flex-w p-l-15" method="GET" action="index.php">
					<button class="flex-c-m trans-04" type="submit">
						<i class="zmdi zmdi-search"></i>
					</button>
					<input class="plh3" type="text" name="search" placeholder="ابحث عن منتج...">
				</form>
			</div>
		</div>

	</header>

	<!-- Cart -->
	<div class="wrap-header-cart js-panel-cart">
		<div class="s-full js-hide-cart"></div>

		<div class="header-cart flex-col-l p-l-65 p-r-25">
			<div class="header-cart-title flex-w flex-sb-m p-b-8">
				<span class="mtext-103 cl2">سلة التسوق</span>

				<div class="fs-35 lh-10 cl2 p-lr-5 pointer hov-cl1 trans-04 js-hide-cart">
					<i class="zmdi zmdi-close"></i>
				</div>
			</div>
			
			<div class="header-cart-content flex-w js-pscroll">
				<ul class="header-cart-wrapitem w-full">
					<!-- سيتم ملؤها ديناميكياً بواسطة JavaScript -->
					<li class="text-center p-t-20 p-b-20">
						<p class="stext-103 cl2">السلة فارغة</p>
					</li>
				</ul>
				
				<div class="w-full">
					<div class="header-cart-total w-full p-tb-40">
						المجموع: ₪0.00
					</div>

					<div class="header-cart-buttons flex-w w-full">
						<a href="shoping-cart.php" class="flex-c-m stext-101 cl0 size-107 bg3 bor2 hov-btn3 p-lr-15 trans-04 m-r-8 m-b-10">
							عرض السلة
						</a>

						<a href="shoping-cart.php" class="flex-c-m stext-101 cl0 size-107 bg3 bor2 hov-btn3 p-lr-15 trans-04 m-b-10">
							إتمام الشراء
						</a>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- تحميل سكريبتات JavaScript بالترتيب الصحيح -->
	<script src="vendor/jquery/jquery-3.2.1.min.js"></script>
	<script src="vendor/animsition/js/animsition.min.js"></script>
	<script src="vendor/bootstrap/js/popper.js"></script>
	<script src="vendor/bootstrap/js/bootstrap.min.js"></script>
	<script src="vendor/select2/select2.min.js"></script>
	<script src="vendor/slick/slick.min.js"></script>
	<script src="js/slick-custom.js?v=2"></script>
	<script src="vendor/isotope/isotope.pkgd.min.js"></script>
	<!--===============================================================================================-->
	<script src="vendor/sweetalert/sweetalert.min.js"></script>
	<!-- السكريبتات الأساسية -->
	<script src="js/main.js"></script>
	<script src="js/cart.js?v=4"></script>
	<script src="js/cart-debug.js"></script>
	<script src="js/language.js?v=9"></script>
