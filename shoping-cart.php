<?php include 'header.php'; ?>

<!-- breadcrumb -->
<div class="container">
	<div class="bread-crumb flex-w p-l-25 p-r-15 p-t-30 p-lr-0-lg">
		<a href="index.php" class="stext-109 cl8 hov-cl1 trans-04">
			الرئيسية
			<i class="fa fa-angle-left m-l-9 m-r-10" aria-hidden="true"></i>
		</a>

		<span class="stext-109 cl4">
			سلة التسوق
		</span>
	</div>
</div>

<!-- Shoping Cart -->
<form class="bg0 p-t-75 p-b-85" method="POST" action="checkout_process.php" id="checkout-form">
	<div class="container">
		<div class="row">
			<div class="col-lg-10 col-xl-7 m-lr-auto m-b-50">
				<div class="m-l-25 m-r--38 m-lr-0-xl">
					<div class="wrap-table-shopping-cart">
						<table class="table-shopping-cart">
							<thead>
								<tr class="table_head">
									<th class="column-1">المنتج</th>
									<th class="column-2"></th>
									<th class="column-3">السعر</th>
									<th class="column-4">الكمية</th>
									<th class="column-5">المجموع</th>
								</tr>
							</thead>
							<tbody id="cart-table-body">
								<!-- سيتم ملئها ديناميكياً -->
								<tr>
									<td colspan="5" class="text-center p-t-40 p-b-40">
										<p class="stext-103 cl2">السلة فارغة</p>
									</td>
								</tr>
							</tbody>
						</table>
					</div>

					<div class="flex-w flex-sb-m bor15 p-t-18 p-b-15 p-lr-40 p-lr-15-sm">
						<div class="flex-w flex-m m-r-20 m-tb-5">
							<input class="stext-104 cl2 plh4 size-117 bor13 p-lr-20 m-r-10 m-tb-5" 
							       type="text" id="coupon-code" placeholder="كود الخصم">
							<button type="button" id="apply-coupon-btn"
							        class="flex-c-m stext-101 cl2 size-118 bg8 bor13 hov-btn3 p-lr-15 trans-04 pointer m-tb-5">
								تطبيق
							</button>
						</div>

						<button type="button" id="update-cart-btn"
						        class="flex-c-m stext-101 cl2 size-119 bg8 bor13 hov-btn3 p-lr-15 trans-04 pointer m-tb-10">
							تحديث السلة
						</button>
					</div>
				</div>
			</div>

			<!-- إجمالي السلة + نموذج بيانات العميل -->
			<div class="col-sm-10 col-lg-7 col-xl-5 m-lr-auto m-b-50">
				<div class="bor10 p-lr-40 p-t-30 p-b-40 m-l-63 m-r-40 m-lr-0-xl p-lr-15-sm">

					<h4 class="mtext-109 cl2 p-b-30">
						إجمالي السلة
					</h4>

					<div class="flex-w flex-t bor12 p-b-13">
						<div class="size-208">
							<span class="stext-110 cl2">
								المجموع الفرعي:
							</span>
						</div>

						<div class="size-209">
							<span class="mtext-110 cl2" id="cart-subtotal">₪0.00</span>
						</div>
					</div>

					<div class="flex-w flex-t bor12 p-t-15 p-b-13" id="discount-row" style="display: none;">
						<div class="size-208">
							<span class="stext-110 cl2">
								الخصم:
							</span>
						</div>

						<div class="size-209">
							<span class="mtext-110 cl3" id="cart-discount">-₪0.00</span>
						</div>
					</div>

					<div class="flex-w flex-t bor12 p-t-15 p-b-13">
						<div class="size-208">
							<span class="stext-110 cl2">
								الشحن:
							</span>
						</div>

						<div class="size-209">
							<span class="mtext-110 cl2" id="cart-shipping">₪0.00</span>
						</div>
					</div>

					<div class="flex-w flex-t p-t-27 p-b-33">
						<div class="size-208">
							<span class="mtext-101 cl2">
								الإجمالي:
							</span>
						</div>

						<div class="size-209 p-t-1">
							<span class="mtext-110 cl2" id="cart-total">₪0.00</span>
						</div>
					</div>

					<!-- نموذج بيانات العميل -->
					<h5 class="mtext-109 cl2 p-b-15 p-t-20" style="border-top: 2px solid #e6e6e6; padding-top: 20px;">
						بيانات العميل
					</h5>

					<div class="p-b-15">
						<label class="stext-110 cl2">الاسم الكامل: <span style="color: red;">*</span></label>
						<input class="size-116 bor13 p-lr-20 m-t-10" 
						       type="text" name="user_name" id="user_name" required>
					</div>

					<div class="p-b-15">
						<label class="stext-110 cl2">رقم الجوال: <span style="color: red;">*</span></label>
						<input class="size-116 bor13 p-lr-20 m-t-10" 
						       type="tel" name="phone" id="phone" required>
					</div>

					<div class="p-b-15">
						<label class="stext-110 cl2">المدينة: <span style="color: red;">*</span></label>
						<select class="size-116 bor13 p-lr-20 m-t-10" 
						        name="city" id="city" required>
							<option value="">اختر المدينة</option>
							<option value="رام الله">رام الله</option>
							<option value="نابلس">نابلس</option>
							<option value="الخليل">الخليل</option>
							<option value="بيت لحم">بيت لحم</option>
							<option value="جنين">جنين</option>
							<option value="طولكرم">طولكرم</option>
							<option value="قلقيلية">قلقيلية</option>
							<option value="سلفيت">سلفيت</option>
							<option value="أريحا">أريحا</option>
							<option value="القدس">القدس</option>
							<option value="الداخل المحتل">الداخل المحتل (48)</option>
						</select>
					</div>

					<div class="p-b-20">
						<label class="stext-110 cl2">العنوان التفصيلي: <span style="color: red;">*</span></label>
						<textarea class="size-116 bor13 p-lr-20 p-tb-10 m-t-10" 
						          name="address" id="address" rows="3" 
						          placeholder="اكتب العنوان الكامل مع رقم المنزل والحي..."
						          required></textarea>
					</div>

					<!-- مناطق التوصيل -->
					<h5 class="mtext-109 cl2 p-b-15 p-t-20" style="border-top: 2px solid #e6e6e6; padding-top: 20px;">
						مناطق التوصيل
					</h5>

					<div class="p-b-15">
						<div class="shipping-region p-b-10">
							<i class="fa fa-map-marker m-l-5" style="color: #717fe0;"></i>
							<span class="stext-110 cl2">الضفة الغربية</span>
						</div>
						<div class="shipping-region p-b-10">
							<i class="fa fa-map-marker m-l-5" style="color: #717fe0;"></i>
							<span class="stext-110 cl2">القدس</span>
						</div>
						<div class="shipping-region p-b-10">
							<i class="fa fa-map-marker m-l-5" style="color: #717fe0;"></i>
							<span class="stext-110 cl2">الداخل المحتل (48)</span>
						</div>
						<p class="stext-111 cl6 p-t-5">رسوم التوصيل تُحدد لاحقًا من شركة التوصيل حسب المنطقة والأسعار المعتمدة لديهم.</p>
					</div>

					<!-- معلومات الدفع -->
					<h5 class="mtext-109 cl2 p-b-15 p-t-20" style="border-top: 2px solid #e6e6e6; padding-top: 20px;">
						طريقة الدفع
					</h5>

					<div class="p-b-20">
						<div class="payment-method">
							<i class="fa fa-money m-l-5" style="color: #717fe0; font-size: 18px;"></i>
							<span class="stext-110 cl2">الدفع عند الاستلام</span>
						</div>
						<p class="stext-111 cl6 p-t-10" style="font-size: 12px;">
							يمكنك الدفع نقداً عند استلام طلبك
						</p>
					</div>

					<!-- حقول مخفية للبيانات -->
					<input type="hidden" name="cart_data" id="cart_data">
					<input type="hidden" name="subtotal" id="subtotal_hidden">
					<input type="hidden" name="shipping" id="shipping_hidden">
					<input type="hidden" name="discount" id="discount_hidden">
					<input type="hidden" name="total" id="total_hidden">

					<!-- زر إتمام الطلب -->
					<button type="submit" id="submit-order-btn"
					        class="flex-c-m stext-101 cl0 size-116 bg3 bor14 hov-btn3 p-lr-15 trans-04 pointer"
					        style="opacity: 0.5; pointer-events: none;">
						إتمام الطلب
					</button>

				</div>
			</div>

		</div>
	</div>
</form>

<style>
.table-shopping-cart {
	width: 100%;
}

.table_head {
	background-color: #f5f5f5;
}

.table_head th {
	padding: 18px 15px;
	font-size: 14px;
	color: #555;
	text-align: center;
	font-weight: 600;
}

.table-shopping-cart tbody tr {
	border-bottom: 1px solid #e6e6e6;
}

.table-shopping-cart tbody td {
	padding: 20px 15px;
	vertical-align: middle;
	text-align: center;
}

.column-1 {
	width: 15%;
	padding-left: 30px !important;
	text-align: right !important;
}

.column-2 {
	width: 35%;
	text-align: right !important;
}

.column-3 {
	width: 15%;
}

.column-4 {
	width: 20%;
}

.column-5 {
	width: 15%;
}

.table-shopping-cart-img {
	width: 80px;
	height: 80px;
	object-fit: cover;
	border-radius: 8px;
}

.cart-product-name {
	font-size: 14px;
	color: #333;
	text-decoration: none;
	display: block;
	margin-bottom: 8px;
	font-weight: 500;
}

.cart-product-name:hover {
	color: #717fe0;
}

.cart-product-size {
	font-size: 12px;
	color: #888;
}

.wrap-num-product {
	border: 1px solid #e6e6e6;
	border-radius: 3px;
	overflow: hidden;
	display: inline-flex;
}

.btn-num-product-down,
.btn-num-product-up {
	width: 45px;
	height: 100%;
	cursor: pointer;
	
	display: flex;
	align-items: center;
	justify-content: center;
	transition: all 0.3s;
}

.btn-num-product-down:hover,
.btn-num-product-up:hover {
	background-color: #000;
	color: white;
}

.num-product {
	width: 50px;
	height: 100%;
	border: none;
	text-align: center;
	font-size: 14px;
}

.btn-remove-item {
	background: none;
	border: none;
	color: #888;
	font-size: 20px;
	cursor: pointer;
	transition: all 0.3s;
	padding: 5px;
}

.btn-remove-item:hover {
	color: #ff4444;
	transform: scale(1.2);
}

.size-116 {
	width: 100%;
	height: 45px;
	border-radius: 5px;
	font-size: 14px;
}

.size-116:focus {
	outline: none;
	border-color: #717fe0;
	box-shadow: 0 0 5px rgba(113, 127, 224, 0.3);
}

textarea.size-116 {
	height: auto;
	resize: vertical;
	font-family: inherit;
}

select.size-116 {
	cursor: pointer;
	appearance: none;
	background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23333' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
	background-repeat: no-repeat;
	background-position: left 15px center;
	padding-right: 40px;
}

.shipping-region {
	display: flex;
	align-items: center;
	padding: 8px;
	background-color: #f9f9f9;
	border-radius: 5px;
}

.payment-method {
	display: flex;
	align-items: center;
	padding: 12px;
	background-color: #f0f7ff;
	border-radius: 5px;
	border: 1px solid #d0e7ff;
}

#discount-row {
	background-color: #f0fff4;
}

@media (max-width: 991px) {
	.column-1,
	.column-2,
	.column-3,
	.column-4,
	.column-5 {
		width: auto;
	}
	
	.table-shopping-cart {
		display: block;
		overflow-x: auto;
	}
	
	.m-l-63 {
		margin-left: 0 !important;
	}
	
	.m-r-40 {
		margin-right: 0 !important;
	}
}
</style>

<script>
// متغيرات عامة
let appliedDiscount = 0;
// التوصيل مجاني لجميع المناطق
let shippingCost = 0;

// تحديث صفحة السلة
function updateCartPage() {
	const cart = JSON.parse(localStorage.getItem('shopping_cart')) || [];
	const tableBody = document.getElementById('cart-table-body');
	const subtotalElement = document.getElementById('cart-subtotal');
	const shippingElement = document.getElementById('cart-shipping');
	const discountElement = document.getElementById('cart-discount');
	const discountRow = document.getElementById('discount-row');
	const totalElement = document.getElementById('cart-total');
	const submitBtn = document.getElementById('submit-order-btn');

	if (cart.length === 0) {
		tableBody.innerHTML = `
			<tr>
				<td colspan="5" class="text-center p-t-40 p-b-40">
					<p class="stext-103 cl2">السلة فارغة</p>
					<a href="index.php" class="stext-101 cl1 p-t-10" style="display: inline-block;">
						<i class="fa fa-shopping-bag m-l-5"></i>
						ابدأ التسوق الآن
					</a>
				</td>
			</tr>
		`;
		subtotalElement.textContent = '₪0.00';
		shippingElement.textContent = '₪0.00';
		totalElement.textContent = '₪0.00';
		submitBtn.style.opacity = '0.5';
		submitBtn.style.pointerEvents = 'none';
		return;
	}

	submitBtn.style.opacity = '1';
	submitBtn.style.pointerEvents = 'auto';

	let subtotal = 0;
	tableBody.innerHTML = cart.map((item, index) => {
		const itemTotal = item.price * item.quantity;
		subtotal += itemTotal;

		return `
			<tr data-index="${index}">
				<td class="column-1">
					<button type="button" class="btn-remove-item" data-index="${index}" title="حذف">
						<i class="zmdi zmdi-close"></i>
					</button>
				</td>

				<td class="column-2">
					<div style="display: flex; align-items: center; gap: 15px;">
						<img src="${item.image}" alt="${item.name}" class="table-shopping-cart-img">
						<div style="text-align: right;">
							<a href="product-detail.php?id=${item.id}" class="cart-product-name">
								${item.name}
							</a>
							${item.size ? `<div class="cart-product-size">الحجم: ${item.size}</div>` : ''}
						</div>
					</div>
				</td>

				<td class="column-3">₪${item.price.toFixed(2)}</td>

				<td class="column-4">
					<div class="wrap-num-product">
						<div class="btn-num-product-down" data-index="${index}">
							<i class="fs-16 zmdi zmdi-minus"></i>
						</div>

						<input class="num-product" type="number" value="${item.quantity}" 
						       data-index="${index}" min="1">

						<div class="btn-num-product-up " data-index="${index}">
							<i class="fs-16 zmdi zmdi-plus"></i>
						</div>
					</div>
				</td>

				<td class="column-5">₪${itemTotal.toFixed(2)}</td>
			</tr>
		`;
	}).join('');

	// حساب الإجمالي
	const discount = appliedDiscount;
	const total = subtotal - discount + shippingCost;

	subtotalElement.textContent = `₪${subtotal.toFixed(2)}`;
	shippingElement.textContent = 'حسب شركة التوصيل';
	
	if (discount > 0) {
		discountElement.textContent = `-₪${discount.toFixed(2)}`;
		discountRow.style.display = 'flex';
	} else {
		discountRow.style.display = 'none';
	}
	
	totalElement.textContent = `₪${total.toFixed(2)}`;

	// تحديث الحقول المخفية
	document.getElementById('cart_data').value = JSON.stringify(cart);
	document.getElementById('subtotal_hidden').value = subtotal.toFixed(2);
	document.getElementById('shipping_hidden').value = shippingCost.toFixed(2);
	document.getElementById('discount_hidden').value = discount.toFixed(2);
	document.getElementById('total_hidden').value = total.toFixed(2);

	// إضافة مستمعي الأحداث
	attachCartPageEvents();
}

// ربط الأحداث
function attachCartPageEvents() {
	// أزرار الحذف
	document.querySelectorAll('.btn-remove-item').forEach(btn => {
		btn.addEventListener('click', function() {
			const index = parseInt(this.dataset.index);
			removeFromCart(index);
		});
	});

	// أزرار زيادة الكمية
	document.querySelectorAll('.btn-num-product-up').forEach(btn => {
		btn.addEventListener('click', function() {
			const index = parseInt(this.dataset.index);
			updateCartQuantity(index, 1);
		});
	});

	// أزرار تقليل الكمية
	document.querySelectorAll('.btn-num-product-down').forEach(btn => {
		btn.addEventListener('click', function() {
			const index = parseInt(this.dataset.index);
			updateCartQuantity(index, -1);
		});
	});

	// حقول إدخال الكمية
	document.querySelectorAll('.num-product').forEach(input => {
		input.addEventListener('change', function() {
			const index = parseInt(this.dataset.index);
			const newQuantity = parseInt(this.value);
			if (newQuantity >= 1) {
				setCartQuantity(index, newQuantity);
			} else {
				this.value = 1;
			}
		});
	});
}

// تحديث الكمية
function updateCartQuantity(index, change) {
	const cart = JSON.parse(localStorage.getItem('shopping_cart')) || [];
	if (cart[index]) {
		cart[index].quantity += change;
		if (cart[index].quantity < 1) {
			cart[index].quantity = 1;
		}
		localStorage.setItem('shopping_cart', JSON.stringify(cart));
		updateCartPage();
		if (window.cart) window.cart.updateUI();
	}
}

// تعيين الكمية
function setCartQuantity(index, quantity) {
	const cart = JSON.parse(localStorage.getItem('shopping_cart')) || [];
	if (cart[index]) {
		cart[index].quantity = quantity;
		localStorage.setItem('shopping_cart', JSON.stringify(cart));
		updateCartPage();
		if (window.cart) window.cart.updateUI();
	}
}

// حذف من السلة
function removeFromCart(index) {
	if (confirm('هل تريد حذف هذا المنتج من السلة؟')) {
		const cart = JSON.parse(localStorage.getItem('shopping_cart')) || [];
		cart.splice(index, 1);
		localStorage.setItem('shopping_cart', JSON.stringify(cart));
		updateCartPage();
		if (window.cart) window.cart.updateUI();
	}
}

// التوصيل مجاني مهما كانت المدينة المختارة
document.getElementById('city')?.addEventListener('change', function() {
	shippingCost = 0;
	updateCartPage();
});

// تطبيق كود الخصم
document.getElementById('apply-coupon-btn')?.addEventListener('click', function() {
	const couponCode = document.getElementById('coupon-code').value.trim();
	const btn = this;
	
	if (!couponCode) {
		alert(window.bkT ? window.bkT('الرجاء إدخال كود الخصم', 'Please enter a coupon code') : 'الرجاء إدخال كود الخصم');
		return;
	}

	// حساب المجموع الفرعي
	const cart = JSON.parse(localStorage.getItem('shopping_cart')) || [];
	let subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);

	// تعطيل الزر أثناء المعالجة
	btn.disabled = true;
	btn.textContent = 'جاري التحقق...';

	// إرسال طلب AJAX للتحقق من الكود
	fetch('check-coupon.php', {
		method: 'POST',
		headers: {
			'Content-Type': 'application/x-www-form-urlencoded',
		},
		body: `code=${encodeURIComponent(couponCode)}&subtotal=${subtotal}`
	})
	.then(response => response.json())
	.then(data => {
		if (data.success) {
			appliedDiscount = parseFloat(data.discount);
			
			// حفظ كود الخصم في حقل مخفي
			if (!document.getElementById('coupon_code_hidden')) {
				const input = document.createElement('input');
				input.type = 'hidden';
				input.name = 'coupon_code';
				input.id = 'coupon_code_hidden';
				document.getElementById('checkout-form').appendChild(input);
			}
			document.getElementById('coupon_code_hidden').value = couponCode;
			
			// تحديث الصفحة
			updateCartPage();
			
			// عرض رسالة نجاح
			alert(data.message + '\nمبلغ الخصم: ₪' + data.discount);
			
			// تعطيل حقل الكوبون بعد التطبيق
			document.getElementById('coupon-code').disabled = true;
			btn.textContent = 'تم التطبيق';
			btn.style.backgroundColor = '#4CAF50';
			btn.style.color = 'white';
		} else {
			alert(data.message);
			btn.disabled = false;
			btn.textContent = 'تطبيق';
		}
	})
	.catch(error => {
		console.error('Error:', error);
		alert('حدث خطأ أثناء التحقق من الكود');
		btn.disabled = false;
		btn.textContent = 'تطبيق';
	});
});

// تحديث السلة
document.getElementById('update-cart-btn')?.addEventListener('click', function() {
	updateCartPage();
	alert(window.bkT ? window.bkT('تم تحديث السلة بنجاح', 'Cart updated successfully') : 'تم تحديث السلة بنجاح');
});

// التحقق من الفورم قبل الإرسال
document.getElementById('checkout-form')?.addEventListener('submit', function(e) {
	const cart = JSON.parse(localStorage.getItem('shopping_cart')) || [];
	
	if (cart.length === 0) {
		e.preventDefault();
		alert(window.bkT ? window.bkT('السلة فارغة! الرجاء إضافة منتجات أولاً', 'Your cart is empty. Please add products first') : 'السلة فارغة! الرجاء إضافة منتجات أولاً');
		return false;
	}

	const city = document.getElementById('city').value;
	if (!city) {
		e.preventDefault();
		alert(window.bkT ? window.bkT('الرجاء اختيار المدينة', 'Please choose a city') : 'الرجاء اختيار المدينة');
		return false;
	}

	// تحديث البيانات النهائية
	document.getElementById('cart_data').value = JSON.stringify(cart);
	
	return true;
});

// تحديث الصفحة عند التحميل
document.addEventListener('DOMContentLoaded', updateCartPage);
</script>

<?php include 'footer.php'; ?>
