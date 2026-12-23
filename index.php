<?php
include 'config.php';

// استقبال الفلاتر من URL
$category = isset($_GET['category']) ? trim($_GET['category']) : 'all';
$minPrice = isset($_GET['min_price']) ? intval($_GET['min_price']) : 0;
$maxPrice = isset($_GET['max_price']) ? intval($_GET['max_price']) : 999999;
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$sort = isset($_GET['sort']) ? strtolower(trim($_GET['sort'])) : 'latest';

// بناء الـ SQL Query
$sql = "SELECT * FROM products WHERE 1=1";

// فلتر الفئة - يقبل القيم القديمة والجديدة بدون تغيير قاعدة البيانات
if ($category != 'all') {
    $categoryAliases = [
        'girl' => ['girl', 'girls', 'girl wear', 'بناتي', 'ملابس بناتي'],
        'boy' => ['boy', 'boys', 'boy wear', 'ولادي', 'ملابس ولادي'],
        'accessories' => ['accessories', 'accessory', 'اكسسوارات', 'إكسسوارات'],
        'mugs' => ['mugs', 'mug', 'أكواب', 'اكواب'],
        'toys' => ['toys', 'toy', 'دباديب', 'دبدوب', 'العاب', 'ألعاب'],
        'scarf' => ['scarf', 'scarves', 'شالات', 'شال']
    ];
    $allowedCategories = $categoryAliases[strtolower($category)] ?? [$category];
    $escapedCategories = array_map(function ($value) use ($conn) {
        return "'" . $conn->real_escape_string($value) . "'";
    }, $allowedCategories);
    $sql .= " AND LOWER(TRIM(category)) IN (" . implode(',', $escapedCategories) . ")";
}

// فلتر السعر
$sql .= " AND price BETWEEN $minPrice AND $maxPrice";

// فلتر البحث
if (!empty($search)) {
    $safeSearch = $conn->real_escape_string($search);
    $sql .= " AND LOWER(name) LIKE LOWER('%" . $safeSearch . "%')";
}

$sortOrder = [
    'latest' => 'id DESC',
    'price_asc' => 'price ASC, id DESC',
    'price_desc' => 'price DESC, id DESC'
];
$sql .= " ORDER BY " . ($sortOrder[$sort] ?? $sortOrder['latest']);

$result = $conn->query($sql);

// تخزين المنتجات في مصفوفة
$products = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}
$totalProducts = count($products);
?>
<?php include 'header.php'; ?>
<style>
       
    
        
        /* تحسينات النصوص
        .ltext-101 {
            font-size: 24px;
            font-weight: 600;
          
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.5);
            margin-bottom: 10px;
        }
        
        .ltext-201 {
            font-size: 50px;
            font-weight: 700;
          
            text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.5);
            line-height: 1.2;
            margin-bottom: 30px;
        }
        
        .ltext-201 span {
            color: #ffcc00;
            display: inline-block;
        }
         */
      
        /* تحسينات للأجهزة اللوحية */
        @media (max-width: 992px) {
            .item-slick1 {
                height: 500px;
            }
            
            .ltext-101 {
                font-size: 22px;
            }
            
            .ltext-201 {
                font-size: 40px;
            }
            
            .p-t-100 {
                padding-top: 80px;
            }
            
            .p-b-30 {
                padding-bottom: 25px;
            }
        }
        
        /* تحسينات للجوالات المتوسطة */
        @media (max-width: 768px) {
            .item-slick1 {
                height: 450px;
            }
            
            .ltext-101 {
                font-size: 20px;
            }
            
            .ltext-201 {
                font-size: 32px;
            }
            
            .p-t-100 {
                padding-top: 70px;
            }
            
            .p-b-30 {
                padding-bottom: 20px;
            }
            
            .size-101 {
                width: 180px;
                height: 45px;
            }
        }
        
        /* تحسينات للجوالات الصغيرة */
        @media (max-width: 576px) {
            .item-slick1 {
                height: 400px;
            }
            
            .ltext-101 {
                font-size: 18px;
            }
            
            .ltext-201 {
                font-size: 28px;
            }
            
       
            
            .layer-slick1 {
                width: 100%;
                display: flex;
               
            }
            
            .p-t-100 {
                padding-top: 60px;
            }
            
            .p-b-30 {
                padding-bottom: 15px;
            }
            
            .size-101 {
                width: 160px;
                height: 45px;
            }
            
            .stext-101 {
                font-size: 14px;
            }
        }
        
        /* تحسينات للجوالات الصغيرة جداً */
        @media (max-width: 380px) {
            .item-slick1 {
                height: 350px;
            }
            
            .ltext-101 {
                font-size: 16px;
            }
            
            .ltext-201 {
                font-size: 24px;
            }
            
            .p-t-100 {
                padding-top: 50px;
            }
        }
        
        /* تحسينات للعرض العمودي على الجوالات */
        @media (max-height: 600px) and (orientation: portrait) {
            .item-slick1 {
                height: 350px;
            }
            
            .ltext-101 {
                font-size: 16px;
                margin-bottom: 5px;
            }
            
            .ltext-201 {
                font-size: 24px;
                margin-bottom: 15px;
            }
            
            .layer-slick1 {
                margin-bottom: 10px;
            }
        }
        
        /* تحسينات للعرض الأفقي على الجوالات */
        @media (max-height: 500px) and (orientation: landscape) {
            .item-slick1 {
                height: 300px;
            }
            
            .flex-col-l-m {
                flex-direction: row;
                justify-content: space-between;
               
            }
            
            .layer-slick1 {
                margin-bottom: 0;
                margin-left: 20px;
                flex: 1;
            }
            
            .p-t-100 {
                padding-top: 20px;
            }
            
            .p-b-30 {
                padding-bottom: 20px;
            }
        }
        
        /* تحسينات التنقل بين الشرائح */
        .slick-prev, .slick-next {
            width: 40px;
            height: 40px;
            z-index: 10;
        }
        
        .slick-prev {
            right: 15px;
            left: auto;
        }
        
        .slick-next {
            left: 15px;
            right: auto;
        }
        
        .slick-prev:before, .slick-next:before {
            font-size: 40px;
            opacity: 0.7;
            color: #fff;
        }
        
        .slick-prev:hover:before, .slick-next:hover:before {
            opacity: 1;
        }
        
        /* تحسينات مؤشرات الشرائح */
        .slick-dots {
            bottom: 20px;
        }
        
        .slick-dots li button:before {
            font-size: 12px;
            color: #fff;
            opacity: 0.5;
        }
        
        .slick-dots li.slick-active button:before {
            opacity: 1;
            color: #ffcc00;
        }
        
        /* دعم RTL الكامل */
        [dir="rtl"] .slick-slide {
            float: right;
        }
        
        [dir="rtl"] .slick-prev {
            right: 15px;
            left: auto;
        }
        
        [dir="rtl"] .slick-next {
            left: 15px;
            right: auto;
        }
        
        /* تحسينات للرسوم المتحركة */
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes zoomIn {
            from {
                opacity: 0;
                transform: scale(0.8);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }
        
        /* تحسينات الأداء */
        .item-slick1 {
            will-change: transform;
        }
        
        .layer-slick1 {
            will-change: transform, opacity;
        }
    </style>
	<!-- Slider -->
	<section class="section-slide">
		<div class="wrap-slick1">
			<div class="slick1">
				<div class="item-slick1" style="background-image: url(images/hero-boys-v2.png);">
					<div class="container h-full">
						<div class="flex-col-l-m h-full p-t-100 p-b-30 respon5">
							<div class="layer-slick1 animated visible-false" data-appear="fadeInDown" data-delay="0">
								<span class="ltext-101 cl2 respon2" data-en="Boys clothing collection">
									مجموعة ملابس أولاد
								</span>
							</div>

							<div class="layer-slick1 animated visible-false" data-appear="fadeInUp" data-delay="800">
								<h2 class="ltext-201 cl2 p-t-19 p-b-43 respon1" data-en="Comfortable clothes for every move">
									ملابس مريحة … تناسب كل حركة
								</h2>
							</div>

							<div class="layer-slick1 animated visible-false" data-appear="zoomIn" data-delay="1600">
								<a href="#banner-section"
									class="flex-c-m stext-101 cl2 size-101 bg1 bor1 hov-btn1 p-lr-15 trans-04">
									<span data-en="Explore the collection">اكتشف المجموعة</span>
								</a>
							</div>
						</div>
					</div>
				</div>

				<div class="item-slick1 bk-slide-girls" style="background-image: url(images/hero-girls-v2.png);">
					<div class="container h-full">
						<div class="flex-col-l-m h-full p-t-100 p-b-30 respon5">
							<div class="layer-slick1 animated visible-false" data-appear="rollIn" data-delay="0">
								<span class="ltext-101 cl2 respon2" data-en="New girls clothing collection">
									مجموعة ملابس البنات الجديدة
								</span>
							</div>

							<div class="layer-slick1 animated visible-false" data-appear="lightSpeedIn"
								data-delay="800">
								<h2 class="ltext-201 cl2 p-t-19 p-b-43 respon1" data-en="Everything here is tempting… try to resist, we see you!">

									كل إشي هون مغري… لا تحاولي تقاومي،
									<br>
									
										إحنا شايفينك!
									
								</h2>
							</div>

							<div class="layer-slick1 animated visible-false" data-appear="slideInUp" data-delay="1600">
								<a href="#banner-section"
									class="flex-c-m stext-101 cl2 size-101 bg1 bor1 hov-btn1 p-lr-15 trans-04">
									<span data-en="Shop now">تسوق الآن</span>
								</a>
							</div>
						</div>
					</div>
				</div>

				<div class="item-slick1" style="background-image: url(images/hero-kids-v2.png);">
					<div class="container h-full">
						<div class="flex-col-l-m h-full p-t-100 p-b-30 respon5">
							<div class="layer-slick1 animated visible-false" data-appear="rotateInDownLeft"
								data-delay="0">
								<span class="ltext-101 cl2 respon2" data-en="Everything your child needs in one place">
									كل احتياجات طفلك في مكان واحد
								</span>
							</div>

							<div class="layer-slick1 animated visible-false" data-appear="rotateInUpRight"
								data-delay="800">
								<h2 class="ltext-201 cl2 p-t-19 p-b-43 respon1" data-en="High quality and competitive prices">
									جودة عالية، وأسعار تنافسية
								</h2>
							</div>

							<div class="layer-slick1 animated visible-false" data-appear="rotateIn" data-delay="1600">
								<a href="#banner-section"
									class="flex-c-m stext-101 cl2 size-101 bg1 bor1 hov-btn1 p-lr-15 trans-04">
									<span data-en="Shop now">تسوق الآن</span>
								</a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>


	<!-- Banner -->
	<div id="banner-section" class="sec-banner bg0 p-t-80 p-b-50">
		<div class="container">
			<div class="row">
				<div class="col-md-6 col-xl-4 p-b-30 m-lr-auto">
					<!-- Block1 -->
					<div class="block1 wrap-pic-w">
						<img src="images/boy.png" alt="بانر">

						<a href="?category=boy#product-section"
							class="block1-txt ab-t-l s-full flex-col-l-sb p-lr-38 p-tb-34 trans-03 respon3">
							<div class="block1-txt-child1 flex-col-l">
								<span class="block1-name ltext-102 trans-04 p-b-8">
										<span data-en="Boys clothing">ملابس ولادي</span>
								</span>
							</div>

							<div class="block1-txt-child2 p-b-4 trans-05">
								<div class="block1-link stext-101 cl0 trans-09">
										<span data-en="Shop now">تسوق الآن</span>
								</div>
							</div>
						</a>
					</div>
				</div>

				<div class="col-md-6 col-xl-4 p-b-30 m-lr-auto">
					<!-- Block1 -->
					<div class="block1 wrap-pic-w">
						<img src="images/girl.png" alt="بانر">

						<a href="?category=girl#product-section"
							class="block1-txt ab-t-l s-full flex-col-l-sb p-lr-38 p-tb-34 trans-03 respon3">
							<div class="block1-txt-child1 flex-col-l">
								<span class="block1-name ltext-102 trans-04 p-b-8">
										<span data-en="Girls clothing">ملابس بناتي</span>
								</span>
							</div>

							<div class="block1-txt-child2 p-b-4 trans-05">
								<div class="block1-link stext-101 cl0 trans-09">
										<span data-en="Shop now">تسوق الآن</span>
								</div>
							</div>
						</a>
					</div>
				</div>

				<div class="col-md-6 col-xl-4 p-b-30 m-lr-auto">
					<!-- Block1 -->
					<div class="block1 wrap-pic-w">
						<img src="images/bandg.png" alt="بانر">

						<a href="?category=accessories#product-section"
							class="block1-txt ab-t-l s-full flex-col-l-sb p-lr-38 p-tb-34 trans-03 respon3">
							<div class="block1-txt-child1 flex-col-l">
								<span class="block1-name ltext-102 trans-04 p-b-8">
										<span data-en="Accessories">اكسسوارات</span>
								</span>
							</div>

							<div class="block1-txt-child2 p-b-4 trans-05">
								<div class="block1-link stext-101 cl0 trans-09">
										<span data-en="Shop now">تسوق الآن</span>
								</div>
							</div>
						</a>
					</div>
				</div>
			</div>
		
			<div class="row justify-content-center">

				<div class="col-md-6 col-xl-4 p-b-30 m-lr-auto">
					<div class="block1 wrap-pic-w">
						<img src="images/teddy.png" alt="بانر">
						<a href="?category=toys#product-section"
							class="block1-txt ab-t-l s-full flex-col-l-sb p-lr-38 p-tb-34 trans-03 respon3">

							<span class="block1-name ltext-102 trans-04 p-b-8" data-en="Teddy bears">دباديب</span>
							<div class="block1-txt-child2 p-b-4 trans-05">
								<div class="block1-link stext-101 cl0 trans-09" data-en="Shop now">تسوق الآن</div>
							</div>
						</a>
					</div>
				</div>

				<div class="col-md-6 col-xl-4 p-b-30 m-lr-auto">
					<div class="block1 wrap-pic-w">
						<img src="images/mug.png" alt="بانر">
						<a href="?category=mugs#product-section"
							class="block1-txt ab-t-l s-full flex-col-l-sb p-lr-38 p-tb-34 trans-03 respon3">
							<span class="block1-name ltext-102 trans-04 p-b-8" data-en="Mugs">أكواب</span>
							<div class="block1-txt-child2 p-b-4 trans-05">
								<div class="block1-link stext-101 cl0 trans-09" data-en="Shop now">تسوق الآن</div>
							</div>
						</a>
					</div>
				</div>

				<div class="col-md-6 col-xl-4 p-b-30 m-lr-auto">
					<div class="block1 wrap-pic-w">
						<img src="images/scarf.png" alt="بانر">
						<a href="?category=scarf#product-section"
							class="block1-txt ab-t-l s-full flex-col-l-sb p-lr-38 p-tb-34 trans-03 respon3">
							<span class="block1-name ltext-102 trans-04 p-b-8" data-en="Scarves">شالات</span>
							<div class="block1-txt-child2 p-b-4 trans-05">
								<div class="block1-link stext-101 cl0 trans-09" data-en="Shop now">تسوق الآن</div>
							</div>
						</a>
					</div>
				</div>
			</div>

		</div>
	</div>


	<!-- Product -->
	<section class="bg0 p-t-23 p-b-140" id="product-section">
		<div class="container">
			<div class="p-b-10">
				<h3 class="ltext-103 cl5">
					نظرة عامة على المنتجات
				</h3>
			</div>

			<div class="flex-w flex-sb-m p-b-52">
				<div class="flex-w flex-l-m filter-tope-group m-tb-10">
					<a href="?category=all&min_price=<?php echo $minPrice; ?>&max_price=<?php echo $maxPrice; ?><?php echo !empty($search) ? '&search='.$search : ''; ?>#product-section" 
					   class="stext-106 cl6 hov1 bor3 trans-04 m-r-32 m-tb-5 <?php echo ($category == 'all') ? 'how-active1' : ''; ?>">
						جميع المنتجات
					</a>

					<a href="?category=girl&min_price=<?php echo $minPrice; ?>&max_price=<?php echo $maxPrice; ?><?php echo !empty($search) ? '&search='.$search : ''; ?>#product-section" 
					   class="stext-106 cl6 hov1 bor3 trans-04 m-r-32 m-tb-5 <?php echo ($category == 'girl') ? 'how-active1' : ''; ?>">
						ملابس بناتي
					</a>

					<a href="?category=boy&min_price=<?php echo $minPrice; ?>&max_price=<?php echo $maxPrice; ?><?php echo !empty($search) ? '&search='.$search : ''; ?>#product-section" 
					   class="stext-106 cl6 hov1 bor3 trans-04 m-r-32 m-tb-5 <?php echo ($category == 'boy') ? 'how-active1' : ''; ?>">
						ملابس ولادي
					</a>

					<a href="?category=accessories&min_price=<?php echo $minPrice; ?>&max_price=<?php echo $maxPrice; ?><?php echo !empty($search) ? '&search='.$search : ''; ?>#product-section" 
					   class="stext-106 cl6 hov1 bor3 trans-04 m-r-32 m-tb-5 <?php echo ($category == 'accessories') ? 'how-active1' : ''; ?>">
						اكسسوارات
					</a>

					<a href="?category=mugs&min_price=<?php echo $minPrice; ?>&max_price=<?php echo $maxPrice; ?><?php echo !empty($search) ? '&search='.$search : ''; ?>#product-section" 
					   class="stext-106 cl6 hov1 bor3 trans-04 m-r-32 m-tb-5 <?php echo ($category == 'mugs') ? 'how-active1' : ''; ?>">
						أكواب
					</a>
					
					<a href="?category=toys&min_price=<?php echo $minPrice; ?>&max_price=<?php echo $maxPrice; ?><?php echo !empty($search) ? '&search='.$search : ''; ?>#product-section" 
					   class="stext-106 cl6 hov1 bor3 trans-04 m-r-32 m-tb-5 <?php echo ($category == 'toys') ? 'how-active1' : ''; ?>">
						دباديب
					</a>
					
					<a href="?category=scarf&min_price=<?php echo $minPrice; ?>&max_price=<?php echo $maxPrice; ?><?php echo !empty($search) ? '&search='.$search : ''; ?>#product-section" 
					   class="stext-106 cl6 hov1 bor3 trans-04 m-r-32 m-tb-5 <?php echo ($category == 'scarf') ? 'how-active1' : ''; ?>">
						شالات
					</a>
				</div>

				<div class="flex-w flex-c-m m-tb-10">
					<div
						class="flex-c-m stext-106 cl6 size-104 bor4 pointer hov-btn3 trans-04 m-r-8 m-tb-4 js-show-filter">
						<i class="icon-filter cl2 m-r-6 fs-15 trans-04 zmdi zmdi-filter-list"></i>
						<i class="icon-close-filter cl2 m-r-6 fs-15 trans-04 zmdi zmdi-close dis-none"></i>
						تصفية حسب الفئات
					</div>

					<div class="flex-c-m stext-106 cl6 size-105 bor4 pointer hov-btn3 trans-04 m-tb-4 js-show-search">
						<i class="icon-search cl2 m-r-6 fs-15 trans-04 zmdi zmdi-search"></i>
						<i class="icon-close-search cl2 m-r-6 fs-15 trans-04 zmdi zmdi-close dis-none"></i>
						بحث
					</div>
				</div>

				<!-- Search product -->
				<div class="dis-none panel-search w-full p-t-10 p-b-15">
					<form method="GET" action="">
						<input type="hidden" name="category" value="<?php echo $category; ?>">
						<input type="hidden" name="min_price" value="<?php echo $minPrice; ?>">
						<input type="hidden" name="max_price" value="<?php echo $maxPrice; ?>">
						<input type="hidden" name="sort" value="<?php echo htmlspecialchars($sort); ?>">
						<div class="bor8 dis-flex p-l-15">
							<button type="submit" class="size-113 flex-c-m fs-16 cl2 hov-cl1 trans-04">
								<i class="zmdi zmdi-search"></i>
							</button>

							<input class="mtext-107 cl2 size-114 plh2 p-r-15" type="text" name="search" value="<?php echo htmlspecialchars($search); ?>"
								placeholder="ابحث عن منتج ...">
						</div>
					</form>
				</div>

				<!-- Filter -->
				<div class="dis-none panel-filter w-full p-t-10">
					<div class="wrap-filter flex-w bg6 w-full p-lr-40 p-t-27 p-lr-15-sm">
						<div class="filter-col1 p-r-15 p-b-27">
							<div class="mtext-102 cl2 p-b-15">
								ترتيب حسب
							</div>

							<ul>
								<li class="p-b-6">
									<a href="?category=<?php echo urlencode($category); ?>&min_price=<?php echo $minPrice; ?>&max_price=<?php echo $maxPrice; ?>&sort=latest<?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>#product-section" class="filter-link stext-106 trans-04 <?php echo ($sort === 'latest') ? 'filter-link-active' : ''; ?>">
										الافتراضي
									</a>
								</li>

								<li class="p-b-6">
									<a href="?category=<?php echo urlencode($category); ?>&min_price=<?php echo $minPrice; ?>&max_price=<?php echo $maxPrice; ?>&sort=price_desc<?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>#product-section" class="filter-link stext-106 trans-04 <?php echo ($sort === 'price_desc') ? 'filter-link-active' : ''; ?>">
										السعر: من الأعلى للأقل
									</a>
								</li>

								<li class="p-b-6">
									<a href="?category=<?php echo urlencode($category); ?>&min_price=<?php echo $minPrice; ?>&max_price=<?php echo $maxPrice; ?>&sort=price_asc<?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>#product-section" class="filter-link stext-106 trans-04 <?php echo ($sort === 'price_asc') ? 'filter-link-active' : ''; ?>">
										السعر: من الأقل للأعلى
									</a>
								</li>

								<li class="p-b-6">
									<a href="?category=<?php echo urlencode($category); ?>&min_price=<?php echo $minPrice; ?>&max_price=<?php echo $maxPrice; ?>&sort=price_desc<?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>#product-section" class="filter-link stext-106 trans-04 <?php echo ($sort === 'price_desc') ? 'filter-link-active' : ''; ?>">
										السعر: من الأعلى للأقل
									</a>
								</li>
							</ul>
						</div>

						<div class="filter-col2 p-r-15 p-b-27">
							<div class="mtext-102 cl2 p-b-15">
								السعر
							</div>

							<ul>
								<li class="p-b-6">
									<a href="?category=<?php echo $category; ?><?php echo !empty($search) ? '&search='.$search : ''; ?>#product-section" 
									   class="filter-link stext-106 trans-04 <?php echo ($minPrice == 0 && $maxPrice == 999999) ? 'filter-link-active' : ''; ?>">
										الجميع
									</a>
								</li>

								<li class="p-b-6">
									<a href="?category=<?php echo $category; ?>&min_price=0&max_price=50<?php echo !empty($search) ? '&search='.$search : ''; ?>#product-section" 
									   class="filter-link stext-106 trans-04 <?php echo ($minPrice == 0 && $maxPrice == 50) ? 'filter-link-active' : ''; ?>">
										₪0.00 - ₪50.00
									</a>
								</li>

								<li class="p-b-6">
									<a href="?category=<?php echo $category; ?>&min_price=50&max_price=100<?php echo !empty($search) ? '&search='.$search : ''; ?>#product-section" 
									   class="filter-link stext-106 trans-04 <?php echo ($minPrice == 50 && $maxPrice == 100) ? 'filter-link-active' : ''; ?>">
										₪50.00 - ₪100.00
									</a>
								</li>

								<li class="p-b-6">
									<a href="?category=<?php echo $category; ?>&min_price=100&max_price=150<?php echo !empty($search) ? '&search='.$search : ''; ?>#product-section" 
									   class="filter-link stext-106 trans-04 <?php echo ($minPrice == 100 && $maxPrice == 150) ? 'filter-link-active' : ''; ?>">
										₪100.00 - ₪150.00
									</a>
								</li>

								<li class="p-b-6">
									<a href="?category=<?php echo $category; ?>&min_price=150&max_price=200<?php echo !empty($search) ? '&search='.$search : ''; ?>#product-section" 
									   class="filter-link stext-106 trans-04 <?php echo ($minPrice == 150 && $maxPrice == 200) ? 'filter-link-active' : ''; ?>">
										₪150.00 - ₪200.00
									</a>
								</li>

								<li class="p-b-6">
									<a href="?category=<?php echo $category; ?>&min_price=200&max_price=999999<?php echo !empty($search) ? '&search='.$search : ''; ?>#product-section" 
									   class="filter-link stext-106 trans-04 <?php echo ($minPrice == 200 && $maxPrice == 999999) ? 'filter-link-active' : ''; ?>">
										₪200.00+
									</a>
								</li>
							</ul>
						</div>
					</div>
				</div>
			</div>
			<div class="row" id="product-container">

			<?php
if ($totalProducts > 0) {
    foreach ($products as $index => $row) {
        $id        = $row['id'];
        $title     = $row['name'];
        $price     = $row['price'];
        $old_price = $row['old_price'];
        $image     = $row['image'];
        $cat       = $row['category'];

        // معالجة مسار الصورة - الصور مخزنة مع المسار الكامل
        if (!empty($image)) {
            // إذا كانت هناك صور متعددة، خذ الأولى
            $image = trim(explode(',', $image)[0]);
        }
        
        // التحقق من وجود الصورة
        if (empty($image)) {
            $image = "uploads/default.png";
        }

        // حساب نسبة الخصم
        $discountHtml = '';
        if (!empty($old_price) && $old_price > $price) {
            $percent = round((($old_price - $price) / $old_price) * 100);
            $discountHtml = '<span class="label-product label-sale">-' . $percent . '%</span>';
        }

        // إخفاء المنتجات بعد أول 8
        $hideClass = ($index >= 8) ? 'product-hidden' : '';

        echo '
        <div class="col-sm-6 col-md-4 col-lg-3 p-b-35 product-item '.$hideClass.'" data-index="'.$index.'">
            <div class="block2">
                <div class="block2-pic hov-img0" style="position: relative;">
                    '.$discountHtml.'
                    
                    <img src="'.$image.'" alt="'.htmlspecialchars($title).'">
                    
                    <a href="#"
                       class="block2-btn flex-c-m stext-103 cl2 size-102 bg0 bor2 hov-btn1
                       p-lr-15 trans-04 js-show-modal1" data-id="'.$id.'">
                        إضافة إلى السلة
                    </a>
                </div>

                <div class="block2-txt flex-w flex-t p-t-14">
                    <div class="block2-txt-child1 flex-col-l">
                        
                        <a href="product-detail.php?id='.$id.'"
                           class="stext-104 cl4 hov-cl1 trans-04 js-name-b2 p-b-6">
                           '.$title.'
                        </a>

                        <div class="price-row">
                            <span class="stext-105 cl3">₪'.$price.'</span>';

                            if (!empty($old_price) && $old_price > $price) {
                                echo '<span class="stext-s"> ₪'.$old_price.' </span>';
                            }

            echo       '</div>
                    </div>

                    <div class="block2-txt-child2 flex-r p-t-3">
                        <a href="shoping-cart.php" class="btn-addcart-b2 dis-block pos-relative js-show-cart" aria-label="فتح صفحة السلة" title="فتح صفحة السلة">
                            <img class="icon-cart1 dis-block trans-04"
                                 src="images/icons/icon-cart.png" alt="CART" style="width:26px;">
                        </a>
                    </div>

                </div>
            </div>
        </div>';
    }

} else {
    echo "<div class='col-12'><p class='text-center'>لا توجد منتجات تطابق معايير البحث.</p></div>";
}
?>

			</div>

			<!-- Load more -->
			<?php if ($totalProducts > 8): ?>
			<div class="flex-c-m flex-w w-full p-t-45">
				<a href="#" id="load-more-btn" class="flex-c-m stext-101 cl5 size-103 bg2 bor1 hov-btn1 p-lr-15 trans-04">
					عرض المزيد (<span id="remaining-count"><?php echo $totalProducts - 8; ?></span>)
				</a>
			</div>
			<?php endif; ?>
		</div>
	</section>
	
	<!-- Modal1 -->
	<div class="wrap-modal1 js-modal1 p-t-60 p-b-20">
		<div class="overlay-modal1 js-hide-modal1"></div>

		<div class="container">
			<div class="bg0 p-t-60 p-b-30 p-lr-15-lg how-pos3-parent">
				<button class="how-pos3 hov3 trans-04 js-hide-modal1">
					<img src="images/icons/icon-close.png" alt="CLOSE">
				</button>

				<div class="row">
					<div class="col-md-6 col-lg-7 p-b-30">
						<div class="p-l-25 p-r-30 p-lr-0-lg">
							<div class="wrap-slick3 flex-sb flex-w">
								<div class="wrap-slick3-dots"></div>
								<div class="wrap-slick3-arrows flex-sb-m flex-w"></div>

								<div class="slick3 gallery-lb">
									<div class="item-slick3" data-thumb="">
										<div class="wrap-pic-w pos-relative">
											<img src="" class="js-modal-image" alt="IMG-PRODUCT">

											<a class="flex-c-m size-108 how-pos1 bor0 fs-16 cl10 bg0 hov-btn3 trans-04 js-modal-image-link"
												href="">
												<i class="fa fa-expand"></i>
											</a>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>

					<div class="col-md-6 col-lg-5 p-b-30">
						<div class="p-r-50 p-t-5 p-lr-0-lg">
							<h4 class="mtext-105 cl2 js-modal-name p-b-14">
								
							</h4>

							<span class="mtext-106 cl2 js-modal-price">
								
							</span>
							<span class="mtext-106 cl3 js-modal-old-price" style="text-decoration: line-through; margin-left: 10px; display: none;">
								
							</span>

							<p class="stext-102 cl3 p-t-23 js-modal-desc">
								
							</p>

							<!--  -->
							<div class="p-t-33">
								<div class="flex-w flex-r-m p-b-10">
									<div class="size-203 flex-c-m respon6">
										الحجم
									</div>

									<div class="size-204 respon6-next">
										<div class="rs1-select2 bor8 bg0">
											<select class="js-select2 js-modal-size" name="size">
												<option value="">اختر خيار</option>
											</select>
											<div class="dropDownSelect2"></div>
										</div>
									</div>
								</div>

								<div class="flex-w flex-r-m p-b-10">
									<div class="size-204 flex-w flex-m respon6-next">
										<div class="wrap-num-product flex-w m-r-20 m-tb-10">
											<div class="btn-num-product-down cl8 hov-btn3 trans-04 flex-c-m">
												<i class="fs-16 zmdi zmdi-minus"></i>
											</div>

											<input class="mtext-104 cl3 txt-center num-product" type="number"
												name="num-product" value="1" min="1">

											<div class="btn-num-product-up cl8 hov-btn3 trans-04 flex-c-m">
												<i class="fs-16 zmdi zmdi-plus"></i>
											</div>
										</div>

										<button type="button"
											class="flex-c-m stext-101 cl2 size-101 bg1 bor1 hov-btn1 p-lr-15 trans-04 js-addcart-detail"
											data-id="">
											إضافة إلى السلة
										</button>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	
	<style>
	/* تنسيق علامة الخصم */
	.label-product {
		position: absolute;
		top: 10px;
		right: 10px;
		z-index: 10;
		padding: 5px 12px;
		font-size: 14px;
		font-weight: bold;
		color: #fff;
		background-color: #000;
		border-radius: 3px;
	}

	.label-sale {
		background-color: #000 !important;
	}

	/* تنسيق المنتجات */
	.product-item {
		display: block;
		float: left;
	}
	
	/* إخفاء المنتجات */
	.product-hidden {
		display: none !important;
	}
	
	#product-container::after {
		content: "";
		display: table;
		clear: both;
	}
	</style>

	<script>
	document.addEventListener("DOMContentLoaded", function () {
		
		// التحكم في الكمية في المودال
		const numProductInput = document.querySelector('.num-product');
		const btnDown = document.querySelector('.btn-num-product-down');
		const btnUp = document.querySelector('.btn-num-product-up');
		
		if (btnDown && btnUp && numProductInput) {
			btnDown.addEventListener('click', function() {
				let currentVal = parseInt(numProductInput.value);
				if (currentVal > 1) {
					numProductInput.value = currentVal - 1;
				}
			});
			
			btnUp.addEventListener('click', function() {
				let currentVal = parseInt(numProductInput.value);
				numProductInput.value = currentVal + 1;
			});
			
			// منع القيم السالبة
			numProductInput.addEventListener('input', function() {
				if (this.value < 1) {
					this.value = 1;
				}
			});
		}
		
		// ميزة عرض المزيد
		const loadMoreBtn = document.getElementById("load-more-btn");
		const remainingCount = document.getElementById("remaining-count");
		
		if (loadMoreBtn) {
			let currentVisible = 8;
			const productsPerLoad = 8;
			const allProducts = document.querySelectorAll(".product-item");
			const totalProducts = allProducts.length;
			
			loadMoreBtn.addEventListener("click", function(e) {
				e.preventDefault();
				
				// عرض 8 منتجات إضافية
				for (let i = currentVisible; i < currentVisible + productsPerLoad && i < totalProducts; i++) {
					allProducts[i].classList.remove("product-hidden");
				}
				
				currentVisible += productsPerLoad;
				
				// تحديث العداد
				const remaining = totalProducts - currentVisible;
				if (remaining > 0) {
					remainingCount.textContent = remaining;
				} else {
					// إخفاء الزر إذا تم عرض جميع المنتجات
					loadMoreBtn.parentElement.style.display = "none";
				}
			});
		}
		
		
		// فتح المودال وتحميل بيانات المنتج
		document.querySelectorAll(".js-show-modal1").forEach(btn => {
			btn.addEventListener("click", function (e) {
				e.preventDefault();

				const productId = this.dataset.id;
				if (!productId) return;

				fetch("ajax-product.php?id=" + productId)
					.then(res => res.json())
					.then(data => {
						if (data.status !== 1) return;

						// الاسم
						document.querySelector(".js-modal-name").innerText = data.name;

						// السعر
						document.querySelector(".js-modal-price").innerText = "₪" + data.price;

						// السعر القديم
						const oldPrice = document.querySelector(".js-modal-old-price");
						if (data.old_price && data.old_price > data.price) {
							oldPrice.innerText = "₪" + data.old_price;
							oldPrice.style.display = "inline";
						} else {
							oldPrice.style.display = "none";
						}

						// الوصف
						document.querySelector(".js-modal-desc").innerText = data.description || "";

						// الصورة
						const modalImage = document.querySelector(".js-modal-image");
						const modalImageLink = document.querySelector(".js-modal-image-link");
						modalImage.src = data.image;
						modalImageLink.href = data.image;

						// الأحجام - تقسيم النص حسب الفاصلة
						const sizeSelect = document.querySelector(".js-modal-size");
						sizeSelect.innerHTML = '<option value="">اختر خيار</option>';
						if (data.sizes && data.sizes.length > 0) {
							// إذا كانت sizes عبارة عن string مفصولة بفاصلة
							if (typeof data.sizes === 'string') {
								const sizesArray = data.sizes.split(',').map(s => s.trim());
								sizesArray.forEach(size => {
									if (size) {
										sizeSelect.innerHTML += `<option value="${size}">${size}</option>`;
									}
								});
							} 
							// إذا كانت sizes عبارة عن array
							else if (Array.isArray(data.sizes)) {
								data.sizes.forEach(size => {
									if (size) {
										sizeSelect.innerHTML += `<option value="${size}">${size}</option>`;
									}
								});
							}
						}

						// إعادة تعيين الكمية إلى 1
						document.querySelector(".num-product").value = 1;

						// حفظ ID المنتج في زر إضافة للسلة
						document.querySelector(".js-addcart-detail").dataset.id = productId;

						// فتح المودال
						document.querySelector(".js-modal1").classList.add("show-modal1");
					})
					.catch(err => console.error(err));
			});
		});

		// إغلاق المودال
		document.querySelectorAll(".js-hide-modal1").forEach(btn => {
			btn.addEventListener("click", () => {
				document.querySelector(".js-modal1").classList.remove("show-modal1");
			});
		});
	});
	</script>

<?php include 'footer.php'; ?>
