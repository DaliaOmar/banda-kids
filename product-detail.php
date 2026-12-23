<?php
include 'config.php';

// التحقق من وجود ID المنتج
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$product_id = intval($_GET['id']);

// جلب بيانات المنتج
$sql = "SELECT * FROM products WHERE id = $product_id";
$result = $conn->query($sql);

if ($result->num_rows === 0) {
    header('Location: index.php');
    exit;
}

$product = $result->fetch_assoc();

// جلب التقييمات المعتمدة فقط
$reviews_sql = "SELECT * FROM product_reviews WHERE product_id = $product_id AND approved = 1 ORDER BY created_at DESC";
$reviews_result = $conn->query($reviews_sql);

// حساب متوسط التقييم
$avg_sql = "SELECT AVG(rating) as avg_rating, COUNT(*) as total_reviews FROM product_reviews WHERE product_id = $product_id AND approved = 1";
$avg_result = $conn->query($avg_sql);
$avg_data = $avg_result->fetch_assoc();
$avg_rating = !empty($avg_data['avg_rating']) ? round($avg_data['avg_rating'], 1) : 0;
$total_reviews = !empty($avg_data['total_reviews']) ? $avg_data['total_reviews'] : 0;

// معالجة اسم الفئة للعرض
$category_names = [
    'boy' => 'ملابس أولاد',
    'girl' => 'ملابس بنات',
    'accessories' => 'إكسسوارات',
    'toys' => 'دباديب',
    'mugs' => 'أكواب',
    'scarf' => 'شالات'
];

$category_display = isset($category_names[$product['category']]) ? $category_names[$product['category']] : 'منتجات';

// معالجة الصور
$images = [];
if (!empty($product['image'])) {
    $image_array = explode(',', $product['image']);
    foreach ($image_array as $img) {
        $img = trim($img);
        if (!empty($img)) {
            if (strpos($img, 'uploads/') === false && strpos($img, 'images/') === false) {
                $img = 'uploads/' . $img;
            }
            $images[] = $img;
        }
    }
}

if (empty($images)) {
    $images = ['uploads/default.png'];
}

// معالجة الأحجام
$sizes = [];
if (!empty($product['sizes'])) {
    $sizes = array_map('trim', explode(',', $product['sizes']));
}

// حساب نسبة الخصم
$discount_percentage = 0;
if (!empty($product['old_price']) && $product['old_price'] > $product['price']) {
    $discount_percentage = round((($product['old_price'] - $product['price']) / $product['old_price']) * 100);
}

// جلب المنتجات ذات الصلة
$related_sql = "SELECT * FROM products WHERE category = '{$product['category']}' AND id != $product_id ORDER BY RAND() LIMIT 8";
$related_result = $conn->query($related_sql);

include 'header.php';
?>

<!-- Material Design Icons CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/material-design-iconic-font/2.2.0/css/material-design-iconic-font.min.css">

<!-- breadcrumb -->
<div class="container" style="margin-top: 3cm;">
    <div class="bread-crumb flex-w p-l-25 p-r-15 p-t-30 p-lr-0-lg">
        <a href="index.php" class="stext-109 cl8 hov-cl1 trans-04">
            الرئيسية
            <i class="fa fa-angle-left m-l-9 m-r-10" aria-hidden="true"></i>
        </a>

        <a href="index.php?category=<?php echo $product['category']; ?>#product-section" class="stext-109 cl8 hov-cl1 trans-04">
            <?php echo $category_display; ?>
            <i class="fa fa-angle-left m-l-9 m-r-10" aria-hidden="true"></i>
        </a>

        <span class="stext-109 cl2">
            <?php echo htmlspecialchars($product['name']); ?>
        </span>
    </div>
</div>

<!-- Product Detail -->
<section class="sec-product-detail bg0 p-t-65 p-b-60">
    <div class="container">
        <div class="row">
            <div class="col-md-6 col-lg-7 p-b-30">
                <div class="p-l-25 p-r-30 p-lr-0-lg">
                    <div class="wrap-slick3 flex-sb flex-w">
                        <div class="wrap-slick3-dots"></div>
                        <div class="wrap-slick3-arrows flex-sb-m flex-w"></div>

                        <div class="slick3 gallery-lb">
                            <?php foreach ($images as $img): 
                                $img = trim($img);
                                if (empty($img) || !file_exists($img)) {
                                    $img = "uploads/default.png";
                                }
                            ?>
                            <div class="item-slick3" data-thumb="<?php echo $img; ?>">
                                <div class="wrap-pic-w pos-relative">
                                    <img src="<?php echo $img; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">

                                    <a class="flex-c-m size-108 how-pos1 bor0 fs-16 cl10 bg0 hov-btn3 trans-04" 
                                       href="<?php echo $img; ?>">
                                        <i class="fa fa-expand"></i>
                                    </a>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-5 p-b-30">
                <div class="p-r-50 p-t-5 p-lr-0-lg">
                    <h4 class="mtext-105 cl2 js-name-detail p-b-14">
                        <?php echo htmlspecialchars($product['name']); ?>
                    </h4>

                    <!-- التقييم -->
                    <?php if ($total_reviews > 0): ?>
                    <div class="p-b-15">
                        <div class="flex-w flex-m">
                            <div class="wrap-rating fs-18 cl11 pointer m-r-10">
                                <?php 
                                for ($i = 1; $i <= 5; $i++) {
                                    if ($i <= floor($avg_rating)) {
                                        echo '<i class="zmdi zmdi-star"></i>';
                                    } elseif ($i == ceil($avg_rating) && $avg_rating - floor($avg_rating) >= 0.5) {
                                        echo '<i class="zmdi zmdi-star-half"></i>';
                                    } else {
                                        echo '<i class="zmdi zmdi-star-outline"></i>';
                                    }
                                }
                                ?>
                            </div>
                            <span class="stext-102 cl2">
                                <?php echo $avg_rating; ?> من 5 (<?php echo $total_reviews; ?> تقييم)
                            </span>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div class="p-b-20">
                        <span class="mtext-106 cl2">
                            ₪<?php echo number_format($product['price'], 2); ?>
                        </span>
                        
                        <?php if (!empty($product['old_price']) && $product['old_price'] > $product['price']): ?>
                        <span class="mtext-106 cl3 m-l-10" style="text-decoration: line-through;">
                            ₪<?php echo number_format($product['old_price'], 2); ?>
                        </span>
                        <span class="stext-105 cl0 m-l-10" style="background: #000; color: #fff; padding: 3px 8px; border-radius: 3px; font-size: 12px;">
                            وفر <?php echo $discount_percentage; ?>%
                        </span>
                        <?php endif; ?>
                    </div>

                    <?php if (!empty($product['description'])): ?>
                    <p class="stext-102 cl2 p-t-10 p-b-23">
                        <?php echo nl2br(htmlspecialchars($product['description'])); ?>
                    </p>
                    <?php endif; ?>

                    <!-- الإضافة للسلة -->
                    <div class="p-t-33">
                        <?php if (count($sizes) > 0): ?>
                        <div class="flex-w flex-r-m p-b-10">
                            <div class="size-203 flex-c-m respon6 cl2">
                                الحجم
                            </div>

                            <div class="size-204 respon6-next">
                                <div class="rs1-select2 bor8 bg0">
                                    <select class="js-select2 js-product-size" name="size" id="product-size">
                                        <option value="">اختر الحجم</option>
                                        <?php foreach ($sizes as $size): ?>
                                        <option value="<?php echo htmlspecialchars($size); ?>">
                                            <?php echo htmlspecialchars($size); ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <div class="dropDownSelect2"></div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <div class="flex-w flex-r-m p-b-10">
                            <div class="size-203 flex-c-m respon6 cl2">
                                الكمية
                            </div>
                            <div class="size-204 flex-w flex-m respon6-next">
                                <div class="wrap-num-product flex-w m-r-20 m-tb-10">
                                    <div class="btn-num-product-down cl8 hov-btn3 trans-04 flex-c-m">
                                        <i class="fs-16 zmdi zmdi-minus"></i>
                                    </div>

                                    <input class="mtext-104 cl2 txt-center num-product" 
                                           type="number" 
                                           name="num-product" 
                                           value="1" 
                                           min="1"
                                           id="product-quantity">

                                    <div class="btn-num-product-up cl8 hov-btn3 trans-04 flex-c-m">
                                        <i class="fs-16 zmdi zmdi-plus"></i>
                                    </div>
                                </div>

                                <button type="button"
                                        class="flex-c-m stext-101 cl2 size-101 bg1 bor1 hov-btn1 p-lr-15 trans-04"
                                        id="add-to-cart-btn"
                                        data-id="<?php echo $product['id']; ?>"
                                        data-name="<?php echo htmlspecialchars($product['name']); ?>"
                                        data-price="<?php echo $product['price']; ?>"
                                        data-image="<?php echo $images[0]; ?>">
                                    أضف إلى السلة
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- معلومات إضافية -->
                    <div class="p-t-30">
                        <div class="p-b-10">
                            <span class="stext-102 cl2">الفئة: </span>
                            <a href="index.php?category=<?php echo $product['category']; ?>#product-section" 
                               class="stext-102 cl2 hov-cl2">
                                <?php echo $category_display; ?>
                            </a>
                        </div>
                        
                        <?php if (count($sizes) > 0): ?>
                        <div class="p-b-10">
                            <span class="stext-102 cl2">الأحجام المتوفرة: </span>
                            <span class="stext-102 cl2">
                                <?php echo implode(', ', $sizes); ?>
                            </span>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- معلومات المنتج التفصيلية والتقييمات -->
        <div class="bor10 m-t-50 p-t-43 p-b-40">
            <div class="tab01">
                <ul class="nav nav-tabs" role="tablist">
                    <li class="nav-item p-b-10">
                        <a class="nav-link active cl2" data-toggle="tab" href="#description" role="tab">الوصف</a>
                    </li>
                    <li class="nav-item p-b-10">
                        <a class="nav-link cl2" data-toggle="tab" href="#reviews" role="tab">
                            التقييمات (<?php echo $total_reviews; ?>)
                        </a>
                    </li>
                </ul>

                <div class="tab-content p-t-43">
                    <!-- الوصف -->
                    <div class="tab-pane fade show active" id="description" role="tabpanel">
                        <div class="how-pos2 p-lr-15-md">
                            <p class="stext-102 cl2">
                                <?php 
                                if (!empty($product['description'])) {
                                    echo nl2br(htmlspecialchars($product['description']));
                                } else {
                                    echo 'لا يوجد وصف متاح لهذا المنتج.';
                                }
                                ?>
                            </p>
                        </div>
                    </div>

                    <!-- التقييمات -->
                    <div class="tab-pane fade" id="reviews" role="tabpanel">
                        <div class="row">
                            <div class="col-sm-10 col-md-8 col-lg-6 m-lr-auto">
                                <div class="p-b-30 m-lr-15-sm">
                                    <!-- عرض التقييمات -->
                                    <?php if ($reviews_result->num_rows > 0): ?>
                                        <?php while ($review = $reviews_result->fetch_assoc()): ?>
                                        <div class="flex-w flex-t p-b-30 bor12">
                                            <div class="size-207">
                                                <div class="flex-w flex-sb-m p-b-5">
                                                    <span class="mtext-107 cl2 p-r-20">
                                                        <?php echo htmlspecialchars($review['customer_name']); ?>
                                                    </span>
                                                    <span class="fs-18 cl11">
                                                        <?php 
                                                        for ($i = 1; $i <= 5; $i++) {
                                                            echo $i <= $review['rating'] ? '<i class="zmdi zmdi-star"></i>' : '<i class="zmdi zmdi-star-outline"></i>';
                                                        }
                                                        ?>
                                                    </span>
                                                </div>
                                                <p class="stext-102 cl2">
                                                    <?php echo nl2br(htmlspecialchars($review['comment'])); ?>
                                                </p>
                                                <span class="stext-103 cl6">
                                                    <?php echo date('d/m/Y', strtotime($review['created_at'])); ?>
                                                </span>
                                            </div>
                                        </div>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <p class="stext-102 cl2 text-center p-t-30 p-b-30">
                                            لا توجد تقييمات بعد. كن أول من يقيم هذا المنتج!
                                        </p>
                                    <?php endif; ?>

                                    <!-- نموذج إضافة تقييم -->
                                    <form class="w-full" id="review-form">
                                        <h5 class="mtext-108 cl2 p-b-10">
                                            أضف تقييمك
                                        </h5>

                                        <div class="flex-w flex-m p-b-20">
                                            <span class="stext-102 cl2 m-r-10">تقييمك:</span>
                                            <div class="wrap-rating fs-24 cl11 pointer" id="rating-stars">
                                                <i class="zmdi zmdi-star-outline item-rating" data-value="1"></i>
                                                <i class="zmdi zmdi-star-outline item-rating" data-value="2"></i>
                                                <i class="zmdi zmdi-star-outline item-rating" data-value="3"></i>
                                                <i class="zmdi zmdi-star-outline item-rating" data-value="4"></i>
                                                <i class="zmdi zmdi-star-outline item-rating" data-value="5"></i>
                                            </div>
                                            <input type="hidden" name="rating" id="rating-value" value="0">
                                        </div>

                                        <div class="row p-b-25">
                                            <div class="col-12 p-b-10">
                                                <label class="stext-102 cl2" for="review-name">الاسم *</label>
                                                <input class="size-111 bor8 stext-102 cl2 p-lr-20" 
                                                       id="review-name" 
                                                       type="text" 
                                                       name="name" 
                                                       required>
                                            </div>

                                            <div class="col-12 p-b-10">
                                                <label class="stext-102 cl2" for="review-email">البريد الإلكتروني *</label>
                                                <input class="size-111 bor8 stext-102 cl2 p-lr-20" 
                                                       id="review-email" 
                                                       type="email" 
                                                       name="email" 
                                                       required>
                                            </div>

                                            <div class="col-12 p-b-10">
                                                <label class="stext-102 cl2" for="review-comment">تعليقك *</label>
                                                <textarea class="size-110 bor8 stext-102 cl2 p-lr-20 p-tb-10" 
                                                          id="review-comment" 
                                                          name="comment" 
                                                          rows="5"
                                                          required></textarea>
                                            </div>
                                        </div>

                                        <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">

                                        <button type="submit" class="flex-c-m stext-101 cl2 size-112 bg1 bor11 hov-btn1 p-lr-15 trans-04 pointer">
                                            إرسال التقييم
                                        </button>
                                        
                                        <p class="stext-103 cl6 p-t-10">
                                            * سيتم مراجعة تقييمك قبل نشره
                                        </p>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Products -->
<?php if ($related_result->num_rows > 0): ?>
<section class="sec-relate-product bg0 p-t-45 p-b-105">
    <div class="container">
        <div class="p-b-45">
            <h3 class="ltext-106 cl2 txt-center">
                منتجات ذات صلة
            </h3>
        </div>

        <div class="wrap-slick2">
            <div class="slick2">
                <?php while ($related = $related_result->fetch_assoc()): 
                    $related_image = 'uploads/default.png';
                    if (!empty($related['image'])) {
                        $rel_img = trim(explode(',', $related['image'])[0]);
                        if (strpos($rel_img, 'uploads/') === false && strpos($rel_img, 'images/') === false) {
                            $rel_img = 'uploads/' . $rel_img;
                        }
                        if (file_exists($rel_img)) {
                            $related_image = $rel_img;
                        }
                    }
                    
                    $related_discount = '';
                    if (!empty($related['old_price']) && $related['old_price'] > $related['price']) {
                        $percent = round((($related['old_price'] - $related['price']) / $related['old_price']) * 100);
                        $related_discount = '<span class="label-product label-sale">-' . $percent . '%</span>';
                    }
                ?>
                <div class="item-slick2 p-l-15 p-r-15 p-t-15 p-b-15">
                    <div class="block2">
                        <div class="block2-pic hov-img0" style="position: relative;">
                            <?php echo $related_discount; ?>
                                                                <img src="<?php echo $related_image; ?>" alt="<?php echo htmlspecialchars($related['name']); ?>">

                            <a href="#" 
                               class="block2-btn flex-c-m stext-103 cl2 size-102 bg0 bor2 hov-btn1 p-lr-15 trans-04 js-show-modal1"
                               data-id="<?php echo $related['id']; ?>">
                                إضافة إلى السلة
                            </a>
                        </div>

                        <div class="block2-txt flex-w flex-t p-t-14">
                            <div class="block2-txt-child1 flex-col-l">
                                <a href="product-detail.php?id=<?php echo $related['id']; ?>" 
                                   class="stext-104 cl2 hov-cl1 trans-04 js-name-b2 p-b-6">
                                    <?php echo htmlspecialchars($related['name']); ?>
                                </a>
                                <div class="price-row">
                                    <span class="stext-105 cl2">
                                        ₪<?php echo number_format($related['price'], 2); ?>
                                    </span>
                                    <?php if (!empty($related['old_price']) && $related['old_price'] > $related['price']): ?>
                                    <span class="stext-s">
                                        ₪<?php echo number_format($related['old_price'], 2); ?>
                                    </span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="block2-txt-child2 flex-r p-t-3">
                                <a href="#" class="btn-addcart-b2 dis-block pos-relative js-show-modal1" data-id="<?php echo $related['id']; ?>">
                                    <img class="icon-cart1 dis-block trans-04" 
                                         src="images/icons/icon-cart.png" 
                                         alt="CART" 
                                         style="width:26px;">
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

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

                        <p class="stext-102 cl2 p-t-23 js-modal-desc">
                            
                        </p>

                        <div class="p-t-33">
                            <div class="flex-w flex-r-m p-b-10">
                                <div class="size-203 flex-c-m respon6 cl2">
                                    الحجم
                                </div>

                                <div class="size-204 respon6-next">
                                    <div class="rs1-select2 bor8 bg0">
                                        <select class="js-select2 js-modal-size" name="size">
                                            <option>اختر خيار</option>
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

                                        <input class="mtext-104 cl2 txt-center num-product" type="number"
                                            name="num-product" value="1" min="1" id="modal-quantity">

                                        <div class="btn-num-product-up cl8 hov-btn3 trans-04 flex-c-m">
                                            <i class="fs-16 zmdi zmdi-plus"></i>
                                        </div>
                                    </div>

                                    <button
                                        class="flex-c-m stext-101 cl0 size-101 bg1 bor1 hov-btn1 p-lr-15 trans-04 js-addcart-detail">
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

.price-row {
    display: flex;
    align-items: center;
    gap: 10px;
}

.stext-s {
    text-decoration: line-through;
    color: #999;
    font-size: 14px;
}

/* تنسيق النجوم */
.wrap-rating i {
    cursor: pointer;
    transition: all 0.3s;
    -webkit-tap-highlight-color: transparent;
    user-select: none;
    -webkit-user-select: none;
    touch-action: manipulation;
}

.wrap-rating i:hover,
.wrap-rating i:active {
    transform: scale(1.2);
}

.item-rating {
    display: inline-block;
    padding: 5px;
    margin: 0 2px;
}

.item-rating.active {
    color: #ffc107 !important;
}

.zmdi-star {
    color: #ffc107;
}

.zmdi-star-outline {
    color: #e6e6e6;
}

.zmdi-star-half {
    color: #ffc107;
}

/* تنسيق النموذج */
.size-111 {
    width: 100%;
    height: 45px;
}

.size-110 {
    width: 100%;
    min-height: 120px;
}

.bor12 {
    border-bottom: 1px solid #e6e6e6;
    margin-bottom: 20px;
}

.nav-tabs .nav-link {
    color: #333;
    font-weight: 500;
}

.nav-tabs .nav-link.active {
    color: #717fe0;
}



/* إصلاح أيقونات النجوم للتقييم */
.zmdi-star::before {
    content: "★";
    font-family: Arial, sans-serif;
}

.zmdi-star-outline::before {
    content: "☆";
    font-family: Arial, sans-serif;
}

.zmdi-star-half::before {
    content: "⯨";
    font-family: Arial, sans-serif;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('Product Detail Page Loaded');
    
    // التحكم في الكمية للصفحة الرئيسية
    const quantityInput = document.getElementById('product-quantity');
    const btnDown = document.querySelectorAll('.btn-num-product-down')[0];
    const btnUp = document.querySelectorAll('.btn-num-product-up')[0];
    
    if (btnDown && btnUp && quantityInput) {
        btnDown.addEventListener('click', function() {
            let currentVal = parseInt(quantityInput.value);
            if (currentVal > 1) {
                quantityInput.value = currentVal - 1;
            }
        });
        
        btnUp.addEventListener('click', function() {
            let currentVal = parseInt(quantityInput.value);
            quantityInput.value = currentVal + 1;
        });
        
        quantityInput.addEventListener('input', function() {
            if (this.value < 1) {
                this.value = 1;
            }
        });
    }
    
    // إضافة إلى السلة - الزر الرئيسي
    const addToCartBtn = document.getElementById('add-to-cart-btn');
    
    if (addToCartBtn) {
        console.log('Add to Cart Button Found');
        
        addToCartBtn.addEventListener('click', function() {
            console.log('Add to Cart Clicked');
            
            const productId = parseInt(this.dataset.id);
            const productName = this.dataset.name;
            const productPrice = parseFloat(this.dataset.price);
            const productImage = this.dataset.image;
            const productQuantity = parseInt(quantityInput.value) || 1;
            
            const sizeSelect = document.getElementById('product-size');
            let productSize = 'حجم واحد';
            
            if (sizeSelect) {
                const selectedSize = sizeSelect.value;
                
                if (sizeSelect.options.length > 1 && (!selectedSize || selectedSize === '')) {
                    alert('الرجاء اختيار الحجم');
                    return;
                }
                
                if (selectedSize) {
                    productSize = selectedSize;
                }
            }
            
            if (typeof window.cart !== 'undefined' && window.cart) {
                window.cart.addItem({
                    id: productId,
                    name: productName,
                    price: productPrice,
                    image: productImage,
                    size: productSize,
                    quantity: productQuantity
                });
                
                // رسالة نجاح
                if (typeof swal !== 'undefined') {
                    swal(productName, "تم إضافته إلى السلة!", "success");
                } else {
                    alert('تم إضافة ' + productName + ' إلى السلة!');
                }
                
                console.log('Item added to cart successfully');
            } else {
                console.error('Cart system not found!');
                alert('حدث خطأ في نظام السلة. الرجاء إعادة تحميل الصفحة.');
            }
        });
    }
    
    // نظام التقييم بالنجوم
    const ratingStars = document.querySelectorAll('.item-rating');
    const ratingValue = document.getElementById('rating-value');
    
    if (ratingStars.length > 0 && ratingValue) {
        ratingStars.forEach(star => {
            // إضافة دعم للمس (touch) والنقر
            star.addEventListener('click', function() {
                selectRating(parseInt(this.dataset.value));
            });
            
            // إضافة دعم اللمس للموبايل
            star.addEventListener('touchend', function(e) {
                e.preventDefault(); // منع النقر المزدوج
                selectRating(parseInt(this.dataset.value));
            });
        });
        
        function selectRating(value) {
            ratingValue.value = value;
            
            ratingStars.forEach((s, index) => {
                if (index < value) {
                    s.classList.remove('zmdi-star-outline');
                    s.classList.add('zmdi-star', 'active');
                } else {
                    s.classList.remove('zmdi-star', 'active');
                    s.classList.add('zmdi-star-outline');
                }
            });
        }
    }
    
    // إرسال التقييم
    const reviewForm = document.getElementById('review-form');
    
    if (reviewForm) {
        reviewForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const rating = parseInt(ratingValue.value);
            
            if (rating === 0) {
                alert('الرجاء اختيار التقييم');
                return;
            }
            
            const formData = new FormData(this);
            
            fetch('submit-review.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('شكراً لك! سيتم مراجعة تقييمك ونشره قريباً.');
                    reviewForm.reset();
                    ratingValue.value = 0;
                    ratingStars.forEach(s => {
                        s.classList.remove('zmdi-star', 'active');
                        s.classList.add('zmdi-star-outline');
                    });
                } else {
                    alert('حدث خطأ: ' + (data.message || 'حاول مرة أخرى'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('حدث خطأ. الرجاء المحاولة مرة أخرى.');
            });
        });
    }
});
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    // فتح المودال وتحميل بيانات المنتج من المنتجات ذات الصلة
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

                    // الأحجام
                    const sizeSelect = document.querySelector(".js-modal-size");
                    sizeSelect.innerHTML = '<option>اختر خيار</option>';
                    if (data.sizes && data.sizes.length > 0) {
                        data.sizes.forEach(size => {
                            sizeSelect.innerHTML += `<option value="${size}">${size}</option>`;
                        });
                    }

                    // حفظ بيانات المنتج في زر الإضافة للسلة
                    const addBtn = document.querySelector(".js-addcart-detail");
                    addBtn.dataset.id = productId;
                    addBtn.dataset.name = data.name;
                    addBtn.dataset.price = data.price;
                    addBtn.dataset.image = data.image;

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

    // زر إضافة للسلة في المودال
    const modalAddBtn = document.querySelector(".js-addcart-detail");
    if (modalAddBtn) {
        modalAddBtn.addEventListener("click", function() {
            const productId = parseInt(this.dataset.id);
            const productName = this.dataset.name;
            const productPrice = parseFloat(this.dataset.price);
            const productImage = this.dataset.image;
            
            const modalQuantity = document.getElementById('modal-quantity');
            const productQuantity = modalQuantity ? parseInt(modalQuantity.value) : 1;
            
            const sizeSelect = document.querySelector(".js-modal-size");
            let productSize = 'حجم واحد';
            
            if (sizeSelect) {
                const selectedSize = sizeSelect.value;
                
                if (sizeSelect.options.length > 1 && (!selectedSize || selectedSize === '' || selectedSize === 'اختر خيار')) {
                    alert('الرجاء اختيار الحجم');
                    return;
                }
                
                if (selectedSize && selectedSize !== 'اختر خيار') {
                    productSize = selectedSize;
                }
            }
            
            if (window.cart) {
                window.cart.addItem({
                    id: productId,
                    name: productName,
                    price: productPrice,
                    image: productImage,
                    size: productSize,
                    quantity: productQuantity
                });
                
                // إغلاق المودال
                document.querySelector(".js-modal1").classList.remove("show-modal1");
            } else {
                alert('حدث خطأ. الرجاء إعادة تحميل الصفحة.');
            }
        });
    }

    // التحكم في الكمية في المودال
    const modalQuantityInput = document.getElementById('modal-quantity');
    const modalBtnDown = document.querySelector('.js-modal1 .btn-num-product-down');
    const modalBtnUp = document.querySelector('.js-modal1 .btn-num-product-up');
    
    if (modalBtnDown && modalBtnUp && modalQuantityInput) {
        modalBtnDown.addEventListener('click', function() {
            let currentVal = parseInt(modalQuantityInput.value);
            if (currentVal > 1) {
                modalQuantityInput.value = currentVal - 1;
            }
        });
        
        modalBtnUp.addEventListener('click', function() {
            let currentVal = parseInt(modalQuantityInput.value);
            modalQuantityInput.value = currentVal + 1;
        });
        
        modalQuantityInput.addEventListener('input', function() {
            if (this.value < 1) {
                this.value = 1;
            }
        });
    }
});
</script>

<?php 
include 'footer.php';
$conn->close();
?>