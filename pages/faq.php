<?php
// pages/faq.php
require_once '../includes/functions.php';
$pageTitle = 'FAQ — Rangpuria Parcel';
require_once '../includes/header.php';

$faqs = [
  'Orders & Shipping' => [
    ['q'=>'How long does delivery take?','a'=>'Standard delivery within Rangpur City takes 1–2 working days. Nationwide delivery takes 3–5 working days depending on location.'],
    ['q'=>'Do you offer free shipping?','a'=>'Yes! Orders above ৳1,000 get free shipping. A flat ৳60 charge applies for orders below that threshold.'],
    ['q'=>'Can I track my order?','a'=>'Yes. After placing your order, log in to your dashboard and go to "My Orders" to view real-time status updates.'],
    ['q'=>'What if I am not home during delivery?','a'=>'Our delivery partner will attempt re-delivery or contact you on your registered phone number to reschedule.'],
  ],
  'Payments' => [
    ['q'=>'What payment methods do you accept?','a'=>'We accept Cash on Delivery (COD) and bKash mobile banking. More payment options are coming soon.'],
    ['q'=>'How do I pay via bKash?','a'=>'During checkout, select bKash, send the amount to our merchant number, and enter the transaction ID in the order form.'],
    ['q'=>'Is COD available everywhere in Bangladesh?','a'=>'Yes, Cash on Delivery is available across all districts in Bangladesh.'],
  ],
  'Returns & Refunds' => [
    ['q'=>'What is your return policy?','a'=>'We accept returns within 7 days of delivery for damaged, defective, or wrong items. Contact us via the Contact page to initiate a return.'],
    ['q'=>'How long do refunds take?','a'=>'Refunds are processed within 3–5 working days after we receive and inspect the returned item.'],
    ['q'=>'Can I exchange a product?','a'=>'Yes, exchanges are available for size or colour issues within 7 days. The product must be unused and in original packaging.'],
  ],
  'Account & Security' => [
    ['q'=>'How do I create an account?','a'=>'Click "Register" in the top navigation bar, fill in your name, email and password, and you\'re set!'],
    ['q'=>'I forgot my password. What do I do?','a'=>'Contact us via the Contact page with your registered email and we will send you a reset link manually (automated reset coming soon).'],
    ['q'=>'Is my personal information safe?','a'=>'Absolutely. All passwords are encrypted and we never share your data with third parties.'],
  ],
];
?>

<div class="page-breadcrumb">
  <div class="container">
    <nav><ol class="breadcrumb mb-0">
      <li class="breadcrumb-item"><a href="<?= SITE_URL ?>">Home</a></li>
      <li class="breadcrumb-item active">FAQ</li>
    </ol></nav>
  </div>
</div>

<section class="section py-5">
  <div class="container" style="max-width:860px">
    <div class="section-title mb-5">
      <h2>Frequently Asked Questions</h2>
      <p>Everything you need to know about shopping with Rangpuria Parcel</p>
    </div>

    <?php foreach($faqs as $section => $questions): ?>
    <h5 class="fw-bold text-primary mb-3 mt-4">
      <?php
      $icons = ['Orders & Shipping'=>'fa-truck','Payments'=>'fa-credit-card','Returns & Refunds'=>'fa-undo','Account & Security'=>'fa-shield-alt'];
      echo '<i class="fas ' . ($icons[$section] ?? 'fa-question-circle') . ' me-2"></i>' . $section;
      ?>
    </h5>
    <div class="accordion mb-4" id="faq<?= str_replace(' ','', $section) ?>">
      <?php foreach($questions as $i => $faq): ?>
      <div class="accordion-item border-0 shadow-soft mb-2 rounded-lg overflow-hidden">
        <h2 class="accordion-header">
          <button class="accordion-button fw-semibold <?= $i > 0 ? 'collapsed' : '' ?>"
                  type="button" data-bs-toggle="collapse"
                  data-bs-target="#faq<?= str_replace(' ','', $section) . $i ?>">
            <?= htmlspecialchars($faq['q']) ?>
          </button>
        </h2>
        <div id="faq<?= str_replace(' ','', $section) . $i ?>" class="accordion-collapse collapse <?= $i === 0 ? 'show' : '' ?>">
          <div class="accordion-body text-muted"><?= htmlspecialchars($faq['a']) ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endforeach; ?>

    <div class="card border-0 shadow-soft rounded-lg p-4 mt-5 text-center">
      <h5 class="fw-bold mb-2">Still have questions?</h5>
      <p class="text-muted mb-3">Our support team is ready to help you.</p>
      <a href="contact.php" class="btn btn-primary btn-lg px-5">
        <i class="fas fa-envelope me-2"></i>Contact Us
      </a>
    </div>
  </div>
</section>

<?php require_once '../includes/footer.php'; ?>
