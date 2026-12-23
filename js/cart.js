// نظام إدارة السلة - يدعم المودال وصفحة التفاصيل
class ShoppingCart {
    constructor() {
        this.cart = this.loadCart();
        this.init();
    }

    // تحميل السلة من localStorage
    loadCart() {
        try {
            const saved = localStorage.getItem('shopping_cart');
            return saved ? JSON.parse(saved) : [];
        } catch (e) {
            console.error('Error loading cart:', e);
            return [];
        }
    }

    // حفظ السلة في localStorage
    saveCart() {
        try {
            localStorage.setItem('shopping_cart', JSON.stringify(this.cart));
        } catch (e) {
            console.error('Error saving cart:', e);
        }
    }

    // إضافة منتج للسلة
    addItem(product) {
        const existingItem = this.cart.find(item => 
            item.id === product.id && item.size === product.size
        );

        if (existingItem) {
            existingItem.quantity += product.quantity;
        } else {
            this.cart.push({
                id: product.id,
                name: product.name,
                price: product.price,
                image: product.image,
                size: product.size,
                quantity: product.quantity
            });
        }

        this.saveCart();
        this.updateUI();
        this.showNotification(window.bkT ? window.bkT('تمت إضافة المنتج إلى السلة بنجاح', 'Product added to cart successfully') : 'تمت إضافة المنتج إلى السلة بنجاح');
    }

    // حذف منتج من السلة
    removeItem(id, size) {
        this.cart = this.cart.filter(item => 
            !(item.id === id && item.size === size)
        );
        this.saveCart();
        this.updateUI();
    }

    // تحديث كمية منتج
    updateQuantity(id, size, quantity) {
        const item = this.cart.find(item => 
            item.id === id && item.size === size
        );
        if (item) {
            item.quantity = quantity;
            if (item.quantity <= 0) {
                this.removeItem(id, size);
            } else {
                this.saveCart();
                this.updateUI();
            }
        }
    }

    // حساب المجموع الكلي
    getTotal() {
        return this.cart.reduce((total, item) => 
            total + (item.price * item.quantity), 0
        );
    }

    // حساب عدد المنتجات
    getItemCount() {
        return this.cart.reduce((count, item) => count + item.quantity, 0);
    }

    // تحديث واجهة السلة
    updateUI() {
        this.updateCartCount();
        this.updateCartItems();
        this.updateCartTotal();
    }

    // تحديث عدد المنتجات في أيقونة الهيدر فقط
    updateCartCount() {
        const count = this.getItemCount();
        
        // تحديث أيقونة الديسكتوب في الهيدر فقط
        const desktopIcon = document.querySelector('header .container-menu-desktop .icon-header-noti');
        if (desktopIcon) {
            desktopIcon.setAttribute('data-notify', count);
            if (count > 0) {
                desktopIcon.style.setProperty('--cart-count', `"${count}"`);
            } else {
                desktopIcon.style.setProperty('--cart-count', '"0"');
            }
        }
        
        // تحديث أيقونة الموبايل في الهيدر فقط
        const mobileIcon = document.querySelector('header .wrap-header-mobile .icon-header-noti');
        if (mobileIcon) {
            mobileIcon.setAttribute('data-notify', count);
            if (count > 0) {
                mobileIcon.style.setProperty('--cart-count', `"${count}"`);
            } else {
                mobileIcon.style.setProperty('--cart-count', '"0"');
            }
        }
    }

    // تحديث قائمة المنتجات في السلة
    updateCartItems() {
        const cartWrapper = document.querySelector('.header-cart-wrapitem');
        
        if (!cartWrapper) return;

        if (this.cart.length === 0) {
            cartWrapper.innerHTML = `
                <li class="text-center p-t-20 p-b-20">
                    <p class="stext-103 cl2">السلة فارغة</p>
                </li>
            `;
            return;
        }

        cartWrapper.innerHTML = this.cart.map(item => `
            <li class="header-cart-item flex-w flex-t m-b-12">
                <div class="header-cart-item-img">
                    <img src="${item.image}" alt="${item.name}">
                </div>

                <div class="header-cart-item-txt p-t-8">
                    <a href="product-detail.php?id=${item.id}" 
                       class="header-cart-item-name m-b-18 hov-cl1 trans-04">
                        ${item.name}
                    </a>

                    <span class="header-cart-item-info">
                        ${item.quantity} × ₪${item.price}
                        ${item.size ? `<br><small>${window.bkT ? window.bkT('الحجم', 'Size') : 'الحجم'}: ${item.size}</small>` : ''}
                    </span>
                </div>

                <div class="header-cart-item-remove">
                    <button class="btn-remove-cart" 
                            data-id="${item.id}" 
                            data-size="${item.size}"
                            style="background: none; border: none; cursor: pointer; color: #888; font-size: 18px;">
                        <i class="zmdi zmdi-close"></i>
                    </button>
                </div>
            </li>
        `).join('');

        // إضافة مستمعي الأحداث لأزرار الحذف
        cartWrapper.querySelectorAll('.btn-remove-cart').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const id = parseInt(btn.dataset.id);
                const size = btn.dataset.size;
                this.removeItem(id, size);
            });
        });
    }

    // تحديث المجموع الكلي
    updateCartTotal() {
        const totalElement = document.querySelector('.header-cart-total');
        
        if (totalElement) {
            const total = this.getTotal();
            totalElement.innerHTML = `${window.bkT ? window.bkT('المجموع', 'Total') : 'المجموع'}: ₪${total.toFixed(2)}`;
        }
    }

    // عرض إشعار
    showNotification(message) {
        // إنشاء عنصر الإشعار
        const notification = document.createElement('div');
        notification.className = 'cart-notification';
        notification.innerHTML = `
            <span>${message}</span>
        `;
        
        document.body.appendChild(notification);

        // إظهار الإشعار
        setTimeout(() => {
            notification.classList.add('show');
        }, 100);

        // إخفاء وحذف الإشعار
        setTimeout(() => {
            notification.classList.remove('show');
            setTimeout(() => {
                notification.remove();
            }, 300);
        }, 3000);

        // فتح السلة لفترة قصيرة
        const cartPanel = document.querySelector('.js-panel-cart');
        if (cartPanel) {
            cartPanel.classList.add('show-header-cart');
            setTimeout(() => {
                cartPanel.classList.remove('show-header-cart');
            }, 2000);
        }
    }

    // تفريغ السلة
    clearCart() {
        this.cart = [];
        this.saveCart();
        this.updateUI();
    }

    // تهيئة النظام
    init() {
        this.updateUI();
        this.setupEventListeners();
    }

    // إعداد مستمعي الأحداث
    setupEventListeners() {
        // زر إضافة للسلة من المودال
        const addToCartModalBtn = document.querySelector('.js-addcart-detail');
        if (addToCartModalBtn) {
            addToCartModalBtn.addEventListener('click', (e) => {
                e.preventDefault();
                this.addFromModal();
            });
        }

        // زر إضافة للسلة من صفحة التفاصيل
        const addToCartDetailBtn = document.getElementById('add-to-cart-btn');
        if (addToCartDetailBtn) {
            addToCartDetailBtn.addEventListener('click', (e) => {
                e.preventDefault();
                this.addFromDetailPage();
            });
        }
    }

    // إضافة منتج من المودال
    addFromModal() {
        const productId = document.querySelector('.js-addcart-detail').dataset.id;
        const productName = document.querySelector('.js-modal-name').innerText;
        const productPrice = parseFloat(
            document.querySelector('.js-modal-price').innerText.replace('₪', '')
        );
        const productImage = document.querySelector('.js-modal-image').src;
        const sizeSelect = document.querySelector('.js-modal-size');
        const productSize = sizeSelect ? sizeSelect.value : '';
        const productQuantity = parseInt(
            document.querySelector('.num-product').value
        ) || 1;

        // التحقق من اختيار الحجم إذا كانت هناك أحجام متاحة
        const hasOptions = sizeSelect && sizeSelect.options.length > 1;
        if (hasOptions && (!productSize || productSize === '' || productSize === 'اختر خيار')) {
            alert(window.bkT ? window.bkT('الرجاء اختيار الحجم', 'Please choose a size') : 'الرجاء اختيار الحجم');
            return;
        }

        // إضافة المنتج
        this.addItem({
            id: parseInt(productId),
            name: productName,
            price: productPrice,
            image: productImage,
            size: productSize || 'حجم واحد',
            quantity: productQuantity
        });

        // إغلاق المودال
        const modal = document.querySelector('.js-modal1');
        if (modal) {
            modal.classList.remove('show-modal1');
        }
    }

    // إضافة منتج من صفحة التفاصيل
    addFromDetailPage() {
        const addBtn = document.getElementById('add-to-cart-btn');
        
        // الحصول على البيانات من الزر
        const productId = addBtn.dataset.id;
        const productName = addBtn.dataset.name;
        const productPrice = parseFloat(addBtn.dataset.price);
        const productImage = addBtn.dataset.image;
        
        // الحصول على الحجم والكمية
        const sizeSelect = document.getElementById('product-size');
        const productSize = sizeSelect ? sizeSelect.value : '';
        const quantityInput = document.getElementById('product-quantity');
        const productQuantity = parseInt(quantityInput.value) || 1;

        // التحقق من اختيار الحجم إذا كانت هناك أحجام متاحة
        if (sizeSelect && sizeSelect.options.length > 1) {
            if (!productSize || productSize === '' || productSize === 'اختر الحجم') {
                alert(window.bkT ? window.bkT('الرجاء اختيار الحجم', 'Please choose a size') : 'الرجاء اختيار الحجم');
                return;
            }
        }

        // إضافة المنتج
        this.addItem({
            id: parseInt(productId),
            name: productName,
            price: productPrice,
            image: productImage,
            size: productSize || 'حجم واحد',
            quantity: productQuantity
        });

        // إعادة تعيين الكمية إلى 1
        if (quantityInput) {
            quantityInput.value = 1;
        }

        // إعادة تعيين الحجم
        if (sizeSelect && sizeSelect.options.length > 1) {
            sizeSelect.selectedIndex = 0;
        }
    }
}

// تهيئة السلة عند تحميل الصفحة
let cart;
document.addEventListener('DOMContentLoaded', function() {
    cart = new ShoppingCart();
});
