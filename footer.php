
	<!-- Footer -->
	<footer class="footer-panda">
		<div class="footer-container">

			<!-- عن الموقع -->
			<div class="footer-column">
				<h3 class="footer-title">عن Banda Kids</h3>
					<p class="footer-text">
						متجر متخصص بملابس ومستلزمات الأطفال بأعلى جودة وأفضل الأسعار.
						نسعد بخدمتكم دائماً ❤️
					</p>
					<div class="footer-column" style="margin-top: 0.5cm;">
						<h3>موقعنا</h3>
						<p>قلقيلية</p>
					</div>
			</div>


			<div class="footer-column">
				<h3>المجموعات</h3>
				<ul>
					<li><a href="index.php?category=girl#product-section">ملابس بناتي</a></li>
					<li><a href="index.php?category=boy#product-section">ملابس ولادي</a></li>
					<li><a href="index.php?category=accessories#product-section">اكسسوارات أطفال</a></li>
					<li><a href="index.php?category=mugs#product-section">أكواب</a></li>
					<li><a href="index.php?category=toys#product-section">دباديب</a></li>
					<li><a href="index.php?category=scarf#product-section">شالات</a></li>
				</ul>
			</div>

			<div class="footer-column">
				<h3>تواصل معنا</h3>
				<p>لأي استفسار تواصل معنا عبر صفحاتنا أو واتساب.</p>
				<div class="footer-social p-t-27" aria-label="صفحات التواصل الاجتماعي">
						<a href="https://facebook.com" target="_blank" rel="noopener noreferrer" aria-label="Facebook" title="Facebook">
							<i class="fa fa-facebook" aria-hidden="true"></i>
						</a>

						<a href="https://instagram.com" target="_blank" rel="noopener noreferrer" aria-label="Instagram" title="Instagram">
							<i class="fa fa-instagram" aria-hidden="true"></i>
						</a>

						<a href="https://wa.me/970599999999" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp" title="WhatsApp">
							<i class="fa fa-whatsapp" aria-hidden="true"></i>
						</a>

						<a href="https://tiktok.com" target="_blank" rel="noopener noreferrer" aria-label="TikTok" title="TikTok">
							<i class="fa fa-music" aria-hidden="true"></i>
						</a>
					</div>
			</div>




		</div>

		<div class="footer-bottom">

				<p class="stext-107 cl6 txt-center">
					© <?php echo date('Y'); ?>
					<span class="js-copyright" data-en="All rights reserved to Banda Kids | Developed by">جميع الحقوق محفوظة لـ Banda Kids | تطوير</span>
					<a href="https://pixeltech.ps" target="_blank" class="cl1 hov-cl2 trans-04">
						بكسل تيك
					</a>
				</p>
			</div>
	</footer>





	<!-- Back to top -->
	<div class="btn-back-to-top" id="myBtn">
		<span class="symbol-btn-back-to-top">
			<i class="zmdi zmdi-chevron-up"></i>
		</span>
	</div>


	<script>
		$(".js-select2").each(function () {
			$(this).select2({
				minimumResultsForSearch: 20,
				dropdownParent: $(this).next('.dropDownSelect2')
			});
		})
	</script>
	<!--===============================================================================================-->
	<script src="vendor/daterangepicker/moment.min.js"></script>
	<script src="vendor/daterangepicker/daterangepicker.js"></script>
	<!--===============================================================================================-->
	<script src="vendor/slick/slick.min.js"></script>
	<script src="js/slick-custom.js"></script>
	<!--===============================================================================================-->
	<script src="vendor/parallax100/parallax100.js"></script>
	<script>
		$('.parallax100').parallax100();
	</script>
	<!--===============================================================================================-->
	<script src="vendor/MagnificPopup/jquery.magnific-popup.min.js"></script>
	<script>
		$('.gallery-lb').each(function () { // the containers for all your galleries
			$(this).magnificPopup({
				delegate: 'a', // the selector for gallery item
				type: 'image',
				gallery: {
					enabled: true
				},
				mainClass: 'mfp-fade'
			});
		});
	</script>
	<!--===============================================================================================-->
	<script src="vendor/isotope/isotope.pkgd.min.js"></script>
	<!--===============================================================================================-->
	<script src="vendor/sweetalert/sweetalert.min.js"></script>
	<script>

		$('.js-addcart-detail').each(function () {
			var nameProduct = $(this).parent().parent().parent().parent().find('.js-name-detail').html();
			$(this).on('click', function () {
				swal(nameProduct, "تم إضافته إلى السلة!", "success");
			});
		});
	</script>
	<!--===============================================================================================-->
	<script src="vendor/perfect-scrollbar/perfect-scrollbar.min.js"></script>
	<script>
		$('.js-pscroll').each(function () {
			$(this).css('position', 'relative');
			$(this).css('overflow', 'hidden');
			var ps = new PerfectScrollbar(this, {
				wheelSpeed: 1,
				scrollingThreshold: 1000,
				wheelPropagation: false,
			});

			$(window).on('resize', function () {
				ps.update();
			})
		});
	</script>
	<script src="js/product-controls.js?v=2"></script>
	<script src="js/navigation-fix.js?v=1"></script>
	<!--===============================================================================================-->


</body>

</html>
