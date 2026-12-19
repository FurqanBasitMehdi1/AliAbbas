<?php
require 'config.php';
$pageTitle  = 'Contact Us';
$activePage = 'contact';

$errors  = [];
$success = false;
$old     = ['name' => '', 'phone' => '', 'email' => '', 'subject' => 'New Car Inquiry', 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $k => $v) {
        $old[$k] = trim($_POST[$k] ?? '');
    }
    if (!csrf_ok())                                          $errors[] = 'Form expire ho gaya, dobara try karein.';
    if (mb_strlen($old['name']) < 3)                         $errors[] = 'Apna naam likhein.';
    if (!preg_match('/^[0-9+\-\s]{10,15}$/', $old['phone'])) $errors[] = 'Sahi phone number likhein.';
    if ($old['email'] !== '' && !filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Email sahi nahi hai.';
    if (mb_strlen($old['message']) < 5)                      $errors[] = 'Message likhein.';

    if (!$errors) {
        $pdo->prepare("INSERT INTO messages (name, phone, email, subject, message) VALUES (?,?,?,?,?)")
            ->execute([$old['name'], $old['phone'], $old['email'], $old['subject'], $old['message']]);
        $success = true;
        $old = ['name' => '', 'phone' => '', 'email' => '', 'subject' => 'New Car Inquiry', 'message' => ''];
    }
}

require 'includes/header.php';
?>

<section class="page-head">
    <div class="container">
        <h1>Contact Us</h1>
        <p class="mb-0">Kisi bhi new car ke baare mein sawal? Humein message karein ya showroom tashreef layein.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="contact-card"><i class="bi bi-geo-alt-fill"></i><div><h6>Showroom Address</h6><p><?= e(SITE_ADDRESS) ?></p></div></div>
                <div class="contact-card"><i class="bi bi-telephone-fill"></i><div><h6>Phone</h6><p><a href="tel:<?= e(preg_replace('/\s+/', '', SITE_PHONE)) ?>"><?= e(SITE_PHONE) ?></a></p></div></div>
                <div class="contact-card"><i class="bi bi-whatsapp"></i><div><h6>WhatsApp</h6><p><a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener">Chat with us</a></p></div></div>
                <div class="contact-card"><i class="bi bi-envelope-fill"></i><div><h6>Email</h6><p><?= e(SITE_EMAIL) ?></p></div></div>
                <div class="contact-card"><i class="bi bi-clock-fill"></i><div><h6>Timing</h6><p><?= e(SITE_TIMING) ?></p></div></div>
            </div>
            <div class="col-lg-7">
                <div class="box p-4">
                    <h4 class="mb-3">Send us a Message</h4>
                    <?php if ($success): ?>
                        <div class="alert alert-success">Shukriya! Aap ka message mil gaya. Hum jald rabta karenge.</div>
                    <?php endif; ?>
                    <?php if ($errors): ?>
                        <div class="alert alert-danger small"><?= implode('<br>', array_map('e', $errors)) ?></div>
                    <?php endif; ?>
                    <form method="post" novalidate>
                        <?= csrf_field() ?>
                        <div class="row g-3">
                            <div class="col-md-6"><input class="form-control" name="name" placeholder="Your Name *" value="<?= e($old['name']) ?>"></div>
                            <div class="col-md-6"><input class="form-control" name="phone" placeholder="Phone *" value="<?= e($old['phone']) ?>"></div>
                            <div class="col-md-6"><input class="form-control" type="email" name="email" placeholder="Email (optional)" value="<?= e($old['email']) ?>"></div>
                            <div class="col-md-6">
                                <select class="form-select" name="subject">
                                    <?php foreach (['New Car Inquiry', 'Price Information', 'Bank Leasing', 'Booking Status', 'Other'] as $s): ?>
                                        <option <?= $old['subject'] === $s ? 'selected' : '' ?>><?= $s ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-12"><textarea class="form-control" name="message" rows="5" placeholder="Aap ka message *"><?= e($old['message']) ?></textarea></div>
                            <div class="col-12"><button class="btn btn-accent btn-lg px-5">Send Message</button></div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require 'includes/footer.php'; ?>
