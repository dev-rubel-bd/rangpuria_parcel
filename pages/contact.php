<?php
// pages/contact.php
require_once '../includes/functions.php';

$success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = sanitize($_POST['name']);
    $email   = sanitize($_POST['email']);
    $subject = sanitize($_POST['subject']);
    $message = sanitize($_POST['message']);

    $db = getDB();
    $db->prepare('INSERT INTO contact_messages (name,email,subject,message) VALUES (:n,:e,:s,:m)')
       ->execute([':n'=>$name, ':e'=>$email, ':s'=>$subject, ':m'=>$message]);
    $success = true;
}

$pageTitle = 'Contact Us — Rangpuria Parcel';
require_once '../includes/header.php';
?>

<div class="page-breadcrumb">
  <div class="container">
    <nav><ol class="breadcrumb mb-0">
      <li class="breadcrumb-item"><a href="<?= SITE_URL ?>">Home</a></li>
      <li class="breadcrumb-item active">Contact Us</li>
    </ol></nav>
  </div>
</div>

<section class="section py-5">
  <div class="container">
    <div class="section-title">
      <h2>📞 Contact Us</h2>
      <p>We're here to help. Reach out anytime!</p>
    </div>

    <div class="row g-5">
      <!-- Contact Info -->
      <div class="col-lg-4">
        <div class="card border-0 shadow-soft rounded-lg p-4 mb-4">
          <h5 class="fw-bold mb-4">Get in Touch</h5>
          <div class="d-flex gap-3 mb-3">
            <div class="cat-icon" style="min-width:44px;width:44px;height:44px;font-size:1.1rem"><i class="fas fa-map-marker-alt"></i></div>
            <div>
              <div class="fw-semibold">Address</div>
              <div class="text-muted small">Rangpur City, Rangpur Division, Bangladesh</div>
            </div>
          </div>
          <div class="d-flex gap-3 mb-3">
            <div class="cat-icon" style="min-width:44px;width:44px;height:44px;font-size:1.1rem"><i class="fas fa-phone-alt"></i></div>
            <div>
              <div class="fw-semibold">Phone</div>
              <a href="tel:<?= SITE_PHONE ?>" class="text-muted small"><?= SITE_PHONE ?></a>
            </div>
          </div>
          <div class="d-flex gap-3 mb-3">
            <div class="cat-icon" style="min-width:44px;width:44px;height:44px;font-size:1.1rem"><i class="fas fa-envelope"></i></div>
            <div>
              <div class="fw-semibold">Email</div>
              <a href="mailto:<?= SITE_EMAIL ?>" class="text-muted small"><?= SITE_EMAIL ?></a>
            </div>
          </div>
          <div class="d-flex gap-3">
            <div class="cat-icon" style="min-width:44px;width:44px;height:44px;font-size:1.1rem"><i class="fas fa-clock"></i></div>
            <div>
              <div class="fw-semibold">Business Hours</div>
              <div class="text-muted small">Saturday–Thursday: 9:00 AM – 9:00 PM<br>Friday: Closed</div>
            </div>
          </div>
        </div>

        <div class="card border-0 shadow-soft rounded-lg p-4">
          <h6 class="fw-bold mb-3">Follow Us</h6>
          <div class="d-flex gap-2 flex-wrap">
            <a href="#" class="btn btn-outline-primary btn-sm"><i class="fab fa-facebook-f me-1"></i>Facebook</a>
            <a href="#" class="btn btn-outline-danger btn-sm"><i class="fab fa-instagram me-1"></i>Instagram</a>
            <a href="#" class="btn btn-outline-success btn-sm"><i class="fab fa-whatsapp me-1"></i>WhatsApp</a>
          </div>
        </div>
      </div>

      <!-- Contact Form -->
      <div class="col-lg-8">
        <div class="card border-0 shadow-soft rounded-lg p-4 mb-5">
          <h5 class="fw-bold mb-4">Send us a Message</h5>
          <?php if($success): ?>
            <div class="alert alert-success">
              <i class="fas fa-check-circle me-2"></i>
              Thank you! Your message has been sent. We'll get back to you within 24 hours.
            </div>
          <?php endif; ?>
          <form method="POST" class="needs-validation" novalidate>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label fw-semibold">Your Name *</label>
                <input type="text" name="name" class="form-control" required placeholder="Full name">
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold">Email Address *</label>
                <input type="email" name="email" class="form-control" required placeholder="your@email.com">
              </div>
              <div class="col-12">
                <label class="form-label fw-semibold">Subject *</label>
                <select name="subject" class="form-select" required>
                  <option value="">Choose a subject</option>
                  <option>Order Inquiry</option>
                  <option>Product Question</option>
                  <option>Return & Refund</option>
                  <option>Delivery Issue</option>
                  <option>Payment Problem</option>
                  <option>Other</option>
                </select>
              </div>
              <div class="col-12">
                <label class="form-label fw-semibold">Message *</label>
                <textarea name="message" class="form-control" rows="5" required placeholder="Write your message here..."></textarea>
              </div>
              <div class="col-12">
                <button type="submit" class="btn btn-primary btn-lg px-5">
                  <i class="fas fa-paper-plane me-2"></i>Send Message
                </button>
              </div>
            </div>
          </form>
        </div>

        <!-- FAQ -->
        <h4 class="fw-bold mb-4">❓ Frequently Asked Questions</h4>
        <div class="accordion" id="faqAccordion">
          <?php
          $faqs = [
            ['Q: How long does delivery take?', 'A: Delivery usually takes 1–3 business days within Rangpur city and 3–5 days for other areas in Bangladesh.'],
            ['Q: What payment methods do you accept?', 'A: We accept Cash on Delivery (COD) and bKash mobile banking for all orders.'],
            ['Q: Can I return a product?', 'A: Yes! We have a 7-day hassle-free return policy. The product must be unused and in original packaging.'],
            ['Q: Is there a minimum order for free shipping?', 'A: Yes, orders above ৳1,000 qualify for free shipping. Orders below that have a flat ৳60 shipping fee.'],
            ['Q: How do I track my order?', 'A: After logging in, go to My Dashboard → My Orders to view your order status and tracking information.'],
            ['Q: Are the products authentic?', 'A: Yes, we source all products directly from verified suppliers and guarantee 100% authentic products.'],
          ];
          foreach($faqs as $i => [$q, $a]):
          ?>
          <div class="accordion-item border-0 shadow-soft rounded-lg mb-2 overflow-hidden">
            <h2 class="accordion-header">
              <button class="accordion-button <?= $i > 0 ? 'collapsed' : '' ?> fw-semibold" type="button"
                      data-bs-toggle="collapse" data-bs-target="#faq<?= $i ?>">
                <?= $q ?>
              </button>
            </h2>
            <div id="faq<?= $i ?>" class="accordion-collapse collapse <?= $i === 0 ? 'show' : '' ?>" data-bs-parent="#faqAccordion">
              <div class="accordion-body text-muted"><?= $a ?></div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require_once '../includes/footer.php'; ?>
