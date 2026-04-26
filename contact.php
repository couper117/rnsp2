<?php
require_once __DIR__ . '/config.php';
$page_title = 'Contact — RNSP';
$msg = '';
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['contact_submit'])) {
  csrf_check();
  $name=trim($_POST['name']??'');$email=trim($_POST['email']??'');$subject=trim($_POST['subject']??'');$message=trim($_POST['message']??'');
  if ($name&&$message&&$conn) { mysqli_query($conn,"INSERT INTO contacts (name,email,subject,message,ip) VALUES('".esc($name)."','".esc($email)."','".esc($subject)."','".esc($message)."','".esc($_SERVER['REMOTE_ADDR']??'')."')"); $msg='ok'; } else $msg='err';
}
include __DIR__.'/includes/header.php';
?>

<main class="py-12 bg-slate-50 dark:bg-brand-dark min-h-screen">
  <div class="container mx-auto px-4 mb-12">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 text-center md:text-left">
      <div>
        <div class="text-brand-primary font-bold uppercase tracking-widest text-xs mb-2">Get in Touch</div>
        <h1 class="text-5xl font-display font-bold uppercase tracking-tighter">Contact <span class="text-brand-primary">Us</span></h1>
      </div>
      <nav class="flex items-center justify-center md:justify-start space-x-2 text-xs font-bold uppercase tracking-widest text-slate-600 dark:text-slate-500">
        <a href="<?= BASE_URL ?>" class="hover:text-slate-900 dark:text-white transition-colors">Home</a>
        <i data-lucide="chevron-right" class="w-3 h-3"></i>
        <span class="text-slate-300">Contact</span>
      </nav>
    </div>
  </div>

  <section class="container mx-auto px-4 pb-24">
    <div class="grid lg:grid-cols-2 gap-16 items-start">
      <!-- Contact Info -->
      <div class="space-y-12">
        <div class="reveal active">
          <h2 class="text-3xl font-display font-bold uppercase tracking-tight mb-4">Reach <span class="text-brand-primary">Out</span></h2>
          <p class="text-slate-600 dark:text-slate-400 text-lg leading-relaxed max-w-md">Questions about leagues, team registration, or the platform? Our team is ready to assist you.</p>
        </div>

        <div class="grid gap-8">
          <?php
          $contact_items = [
            ['icon' => 'map-pin', 'label' => 'Address', 'value' => cfg('contact_address', 'Kigali, Rwanda')],
            ['icon' => 'phone', 'label' => 'Phone', 'value' => cfg('contact_phone', '+250 788 000 000')],
            ['icon' => 'mail', 'label' => 'Email', 'value' => cfg('contact_email', 'info@rnsp.rw')],
          ];
          foreach ($contact_items as $item):
          ?>
            <div class="flex items-start space-x-6 reveal active">
              <div class="w-14 h-14 rounded-2xl bg-white shadow-sm dark:shadow-none dark:bg-white/5 border border-slate-200 dark:border-white/10 flex items-center justify-center text-brand-primary">
                <i data-lucide="<?= $item['icon'] ?>" class="w-6 h-6"></i>
              </div>
              <div>
                <div class="text-[10px] font-bold uppercase tracking-[0.2em] text-slate-600 dark:text-slate-500 mb-1"><?= $item['label'] ?></div>
                <div class="text-xl font-bold text-slate-900 dark:text-white"><?= e($item['value']) ?></div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <!-- Social links -->
        <div class="pt-8 border-t border-slate-200 dark:border-white/5 flex items-center space-x-4 reveal active">
          <span class="text-[10px] font-bold uppercase tracking-widest text-slate-600 dark:text-slate-500 mr-2">Follow Us</span>
          <?php foreach (['facebook','twitter','instagram','youtube'] as $s): ?>
            <a href="#" class="w-10 h-10 rounded-full bg-white shadow-sm dark:shadow-none dark:bg-white/5 border border-slate-200 dark:border-white/10 flex items-center justify-center hover:bg-brand-primary transition-all group">
              <i data-lucide="<?= $s ?>" class="w-4 h-4 text-slate-600 dark:text-slate-400 group-hover:text-slate-900 dark:text-white"></i>
            </a>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Contact Form -->
      <div class="reveal active">
        <div class="glass-card p-8 md:p-12 rounded-3xl relative overflow-hidden">
          <!-- Form Header -->
          <div class="mb-10">
            <h3 class="text-2xl font-display font-bold uppercase mb-2">Send a Message</h3>
            <p class="text-slate-600 dark:text-slate-500 text-sm">We'll get back to you within 24 hours.</p>
          </div>

          <?php if ($msg==='ok'): ?>
            <div class="mb-8 p-4 bg-green-500/10 border border-green-500/20 text-green-500 rounded-xl flex items-center space-x-3 text-sm font-bold">
              <i data-lucide="check-circle" class="w-5 h-5"></i>
              <span>Message sent successfully! We will contact you soon.</span>
            </div>
          <?php endif; ?>
          
          <?php if ($msg==='err'): ?>
            <div class="mb-8 p-4 bg-red-500/10 border border-red-500/20 text-red-500 rounded-xl flex items-center space-x-3 text-sm font-bold">
              <i data-lucide="alert-circle" class="w-5 h-5"></i>
              <span>Please fill in all required fields.</span>
            </div>
          <?php endif; ?>

          <form method="POST" class="space-y-6">
            <?= csrf_field() ?>
            <div class="grid md:grid-cols-2 gap-6">
              <div class="space-y-2">
                <label class="text-[10px] font-bold uppercase tracking-widest text-slate-600 dark:text-slate-500 px-1">Full Name *</label>
                <input type="text" name="name" required placeholder="John Doe" 
                       class="w-full bg-white shadow-sm dark:shadow-none dark:bg-white/5 border border-slate-200 dark:border-white/10 rounded-xl px-4 py-3 text-slate-900 dark:text-white focus:border-brand-primary outline-none transition-all">
              </div>
              <div class="space-y-2">
                <label class="text-[10px] font-bold uppercase tracking-widest text-slate-600 dark:text-slate-500 px-1">Email Address</label>
                <input type="email" name="email" placeholder="john@example.com" 
                       class="w-full bg-white shadow-sm dark:shadow-none dark:bg-white/5 border border-slate-200 dark:border-white/10 rounded-xl px-4 py-3 text-slate-900 dark:text-white focus:border-brand-primary outline-none transition-all">
              </div>
            </div>
            <div class="space-y-2">
              <label class="text-[10px] font-bold uppercase tracking-widest text-slate-600 dark:text-slate-500 px-1">Subject</label>
              <input type="text" name="subject" placeholder="How can we help?" 
                     class="w-full bg-white shadow-sm dark:shadow-none dark:bg-white/5 border border-slate-200 dark:border-white/10 rounded-xl px-4 py-3 text-slate-900 dark:text-white focus:border-brand-primary outline-none transition-all">
            </div>
            <div class="space-y-2">
              <label class="text-[10px] font-bold uppercase tracking-widest text-slate-600 dark:text-slate-500 px-1">Message *</label>
              <textarea name="message" required rows="5" placeholder="Tell us more about your inquiry..."
                        class="w-full bg-white shadow-sm dark:shadow-none dark:bg-white/5 border border-slate-200 dark:border-white/10 rounded-xl px-4 py-3 text-slate-900 dark:text-white focus:border-brand-primary outline-none transition-all"></textarea>
            </div>
            <button type="submit" name="contact_submit" 
                    class="w-full bg-brand-primary hover:bg-red-600 text-white py-4 rounded-xl font-bold uppercase tracking-widest text-sm shadow-glow transition-all active:scale-[0.98]">
              Send Message
            </button>
          </form>

          <!-- Bg Decoration -->
          <div class="absolute -right-24 -bottom-24 w-64 h-64 bg-brand-primary/5 rounded-full blur-[100px] -z-10"></div>
        </div>
      </div>
    </div>
  </section>
</main>

<?php include __DIR__.'/includes/footer.php'; ?>
