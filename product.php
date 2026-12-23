<?php 
include 'config.php'; 
include 'header.php'; 
?>

<!-- Product -->
<section class="bg0 p-t-23 p-b-140" style="margin-top: 3cm;">
    <div class="container">

        <?php
        // استقبال البحث والفئة
        $category = isset($_GET['category']) ? trim($_GET['category']) : '';
        $search   = isset($_GET['search']) ? trim($_GET['search']) : '';

        // بناء الاستعلام
        $sql = "SELECT * FROM products WHERE 1";

        if ($category !== '') {
            $categoryEscaped = $conn->real_escape_string($category);
            $sql .= " AND category = '$categoryEscaped'";
        }

        if ($search !== '') {
            $searchEscaped = $conn->real_escape_string($search);
            $sql .= " AND name LIKE '%$searchEscaped%'";
        }

        $sql .= " ORDER BY id DESC";
        $result = $conn->query($sql);
        ?>

        <!-- الفلاتر + البحث -->
        <div class="flex-w flex-sb-m p-b-52">

            <!-- الفئات -->
            <div class="flex-w flex-l-m filter-tope-group m-tb-10">
                <a href="products.php" class="stext-106 cl6 hov1 bor3 trans-04 m-r-32 m-tb-5 <?= $category=='' ? 'how-active1' : '' ?>">جميع المنتجات</a>

                <a href="products.php?category=girl<?= $search ? '&search='.$search : '' ?>"
                   class="stext-106 cl6 hov1 bor3 trans-04 m-r-32 m-tb-5 <?= $category=='girl' ? 'how-active1' : '' ?>">ملابس بناتي</a>

                <a href="products.php?category=boy<?= $search ? '&search='.$search : '' ?>"
                   class="stext-106 cl6 hov1 bor3 trans-04 m-r-32 m-tb-5 <?= $category=='boy' ? 'how-active1' : '' ?>">ملابس ولادي</a>

                <a href="products.php?category=accessories<?= $search ? '&search='.$search : '' ?>"
                   class="stext-106 cl6 hov1 bor3 trans-04 m-r-32 m-tb-5 <?= $category=='accessories' ? 'how-active1' : '' ?>">اكسسوارات</a>

                <a href="products.php?category=mugs<?= $search ? '&search='.$search : '' ?>"
                   class="stext-106 cl6 hov1 bor3 trans-04 m-r-32 m-tb-5 <?= $category=='mugs' ? 'how-active1' : '' ?>">أكواب</a>

                <a href="products.php?category=toys<?= $search ? '&search='.$search : '' ?>"
                   class="stext-106 cl6 hov1 bor3 trans-04 m-r-32 m-tb-5 <?= $category=='toys' ? 'how-active1' : '' ?>">دباديب</a>

                <a href="products.php?category=scarf<?= $search ? '&search='.$search : '' ?>"
                   class="stext-106 cl6 hov1 bor3 trans-04 m-r-32 m-tb-5 <?= $category=='scarf' ? 'how-active1' : '' ?>">شالات</a>
            </div>

            <!-- البحث -->
            <form method="get" action="products.php" class="flex-c-m stext-106 cl6 size-105 bor4 pointer hov-btn3 trans-04">

                <?php if ($category !== ''): ?>
                    <input type="hidden" name="category" value="<?= htmlspecialchars($category) ?>">
                <?php endif; ?>

                <input type="text"
                       name="search"
                       placeholder="ابحث عن منتج..."
                       value="<?= htmlspecialchars($search) ?>"
                       class="mtext-107 cl2 size-114 plh2 p-r-15">

                <button type="submit" class="size-113 flex-c-m fs-16 cl2 hov-cl1 trans-04">
                    <i class="zmdi zmdi-search"></i>
                </button>
            </form>

        </div>

        <!-- المنتجات -->
        <div class="row isotope-grid">

            <?php
            if ($result && $result->num_rows > 0) {

                while ($row = $result->fetch_assoc()) {

                    $id        = $row['id'];
                    $title     = $row['name'];
                    $price     = $row['price'];
                    $old_price = $row['old_price'];
                    $category_item = $row['category'];

                    // صورة المنتج
                    $image = (!empty($row['image']) && file_exists(__DIR__ . '/' . $row['image']))
                        ? $row['image']
                        : "images/default.png";

                    // الخصم
                    $discountHtml = '';
                    if (!empty($old_price) && $old_price > $price) {
                        $percent = round((($old_price - $price) / $old_price) * 100);
                        $discountHtml = '<div class="discount-badge">-' . $percent . '%</div>';
                    }

                    echo '
                    <div class="col-sm-6 col-md-4 col-lg-3 p-b-35 isotope-item '.$category_item.'">
                        <div class="block2">

                            <div class="block2-pic hov-img0">
                                '.$discountHtml.'
                                <img src="'.$image.'" alt="'.$title.'">

                                <a href="product-detail.php?id='.$id.'"
                                   class="block2-btn flex-c-m stext-103 cl2 size-102 bg0 bor2 hov-btn1 p-lr-15 trans-04">
                                   عرض المنتج
                                </a>
                            </div>

                            <div class="block2-txt flex-w flex-t p-t-14">
                                <div class="block2-txt-child1 flex-col-l">

                                    <a href="product-detail.php?id='.$id.'"
                                       class="stext-104 cl4 hov-cl1 trans-04 p-b-6">
                                       '.$title.'
                                    </a>

                                    <div class="price-row">
                                        <span class="stext-105 cl3">₪'.$price.'</span>';

                                        if (!empty($old_price) && $old_price > $price) {
                                            echo '<span class="stext-s">₪'.$old_price.'</span>';
                                        }

                    echo        '</div>
                                </div>

                                <div class="block2-txt-child2 flex-r p-t-3">
                                    <a href="#" class="btn-addcart-b2 dis-block pos-relative">
                                        <img src="images/icons/icon-cart.png" alt="CART" style="width:26px;">
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>';
                }

            } else {
                echo "<p class='text-center'>لا توجد منتجات حالياً.</p>";
            }
            ?>

        </div>

    </div>
</section>

<?php include 'footer.php'; ?>
