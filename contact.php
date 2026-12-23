<?php
$sent = false;
$whatsapp_url = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');
    if ($name !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) && $message !== '') {
        $sent = true;
        $whatsapp_url = 'https://wa.me/970599999999?text=' . rawurlencode("مرحباً Banda Kids، أنا {$name}.\n{$message}\nالبريد: {$email}");
    }
}
include 'header.php';
?>
<main>
  <section class="bk-page-hero">
    <div class="container">
      <div class="bk-eyebrow" data-en="We would love to hear from you">نحن نحب أن نسمع منكم</div>
      <h1 class="bk-title" data-en="Get in touch easily">تواصلوا معنا<br>بكل سهولة</h1>
      <p class="bk-lead" data-en="Have a question about sizing or an order? Leave us a message and we will be happy to help.">لديكم سؤال عن المقاس أو الطلب؟ اتركوا لنا رسالة وسنكون سعداء بمساعدتكم.</p>
    </div>
  </section>
  <section class="bk-section">
    <div class="container">
      <div class="row align-items-stretch">
        <div class="col-lg-5 p-b-30">
          <div class="bk-card">
            <div class="bk-icon"><i class="fa fa-comments-o"></i></div>
            <h2 data-en="We are happy to hear from you">يسعدنا تواصلكم</h2>
            <p class="m-b-25" data-en="The Banda Kids team is here to answer your questions and help you choose the right piece.">فريق Banda Kids موجود للإجابة عن استفساراتكم ومساعدتكم في اختيار القطعة المناسبة.</p>
            <ul class="bk-contact-list">
              <li><i class="fa fa-map-marker"></i><span data-en="Qalqilya, Palestine">قلقيلية، فلسطين</span></li>
              <li><i class="fa fa-whatsapp"></i><span><a href="https://wa.me/970599999999" target="_blank" rel="noopener" data-en="WhatsApp: 059 999 9999">واتساب: 059 999 9999</a></span></li>
              <li><i class="fa fa-envelope-o"></i><span><a href="mailto:hello@bandakids.com">hello@bandakids.com</a></span></li>
              <li><i class="fa fa-clock-o"></i><span data-en="We receive your messages daily">نستقبل رسائلكم يومياً</span></li>
            </ul>
          </div>
        </div>
        <div class="col-lg-7 p-b-30">
          <div class="bk-contact-form">
            <?php if ($sent): ?><div class="alert alert-success">تم تجهيز رسالتك. اضغط الزر التالي لإرسالها مباشرة عبر واتساب.</div><p class="m-b-20"><a class="bk-submit" href="<?= htmlspecialchars($whatsapp_url, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener">إرسال عبر واتساب <i class="fa fa-whatsapp m-r-5"></i></a></p><?php endif; ?>
            <h2 class="m-b-20" data-en="Send a message">أرسل رسالة</h2>
            <form method="post" action="contact.php">
              <label for="contact-name" data-en="Name">الاسم</label>
              <input id="contact-name" type="text" name="name" required placeholder="اكتب اسمك" data-bk-placeholder="اكتب اسمك">
              <label for="contact-email" data-en="Email">البريد الإلكتروني</label>
              <input id="contact-email" type="email" name="email" required placeholder="name@example.com">
              <label for="contact-message" data-en="Your message">رسالتك</label>
              <textarea id="contact-message" name="message" rows="5" required placeholder="كيف يمكننا مساعدتك؟" data-bk-placeholder="كيف يمكننا مساعدتك؟"></textarea>
              <button class="bk-submit" type="submit">إرسال الرسالة <i class="fa fa-paper-plane-o m-r-5"></i></button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>
<?php include 'footer.php'; ?>
