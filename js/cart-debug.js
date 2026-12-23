// سكريبت بسيط لتحديث أيقونة السلة في الهيدر
(function() {
    'use strict';
    
    // وظيفة لتحديث عدد السلة في الهيدر فقط
    function updateHeaderCartCount() {
        let cartCount = 0;
        
        // قراءة عدد المنتجات من localStorage
        try {
            const savedCart = localStorage.getItem('shopping_cart');
            if (savedCart) {
                const cart = JSON.parse(savedCart);
                cartCount = cart.reduce((total, item) => total + item.quantity, 0);
            }
        } catch (e) {
            console.error('Error reading cart:', e);
        }
        
        // تحديث أيقونة الديسكتوب
        const desktopIcon = document.querySelector('header .container-menu-desktop .icon-header-noti');
        if (desktopIcon) {
            desktopIcon.setAttribute('data-notify', cartCount);
        }
        
        // تحديث أيقونة الموبايل
        const mobileIcon = document.querySelector('header .wrap-header-mobile .icon-header-noti');
        if (mobileIcon) {
            mobileIcon.setAttribute('data-notify', cartCount);
        }
    }
    
    // تحديث عند تحميل الصفحة
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', updateHeaderCartCount);
    } else {
        updateHeaderCartCount();
    }
    
    // تحديث عند تغيير localStorage (عند فتح الموقع في تاب آخر)
    window.addEventListener('storage', function(e) {
        if (e.key === 'shopping_cart') {
            updateHeaderCartCount();
        }
    });
    
    // تحديث دوري كل ثانية للتأكد
    setInterval(updateHeaderCartCount, 1000);
    
})();