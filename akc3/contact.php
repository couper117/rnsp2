<?php require_once __DIR__ . '/config.php'; $page_title='Contact'; $ok=''; $err='';
if($_POST){
  $name=trim($_POST['name']??''); $em=trim($_POST['email']??''); $body=trim($_POST['message']??'');
  if(!$name||!$em||!$body) $err='Please fill all required fields.';
  else $ok='Thank you! Your message has been received.';
}
include __DIR__ . '/includes/header.php';?>

<main class="py-12 bg-slate-50 dark:bg-brand-dark min-h-screen">
  <div class="container mx-auto px-4 mb-12">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
      <div>
        <div class="text-brand-primary font-bold uppercase tracking-widest text-xs mb-2">Get in Touch</div>
        <h1 class="text-5xl font-display font-bold uppercase tracking-tighter">Contact <span class="text-brand-primary">Us</span></h1>
      </div>
      <nav class="flex items-center space-x-2 text-xs font-bold uppercase tracking-widest text-slate-600 dark:text-slate-500">
        <a href="<?= BASE_URL ?>" class="hover:text-slate-900 dark:text-white transition-colors">Home</a>
        <i data-lucide="chevron-right" class="w-3 h-3"></i>
        <span class="text-slate-300">Contact</span>
      </nav>
    </div>
  </div>

  <section class="container mx-auto px-4 pb-24">
    <div class="grid lg:grid-cols-2 gap-16 items-start">
      <!-- Contact Form -->
      <div class="reveal active order-2 lg:order-1">
        <div class="glass-card p-8 md:p-12 rounded-3xl relative overflow-hidden">
          <div class="mb-10">
            <h3 class="text-2xl font-display font-bold uppercase mb-2 text-slate-900 dark:text-white">Send a Message</h3>
            <p class="text-slate-600 dark:text-slate-500 text-sm">We value your feedback and inquiries.</p>
          </div>

          <?php if($ok):?>
            <div class="mb-8 p-4 bg-green-500/10 border border-green-500/20 text-green-500 rounded-xl flex items-center space-x-3 text-sm font-bold">
              <i data-lucide="check-circle" class="w-5 h-5"></i>
              <span><?=e($ok)?></span>
            </div>
          <?php endif;?>
          
          <?php if($err):?>
            <div class="mb-8 p-4 bg-red-500/10 border border-red-500/20 text-red-500 rounded-xl flex items-center space-x-3 text-sm font-bold">
              <i data-lucide="alert-circle" class="w-5 h-5"></i>
              <span><?=e($err)?></span>
            </div>
          <?php endif;?>

          <form method="POST" class="space-y-6">
            <div class="grid md:grid-cols-2 gap-6">
              <div class="space-y-2">
                <label class="text-[10px] font-bold uppercase tracking-widest text-slate-600 dark:text-slate-500 px-1">Your Name *</label>
                <input type="text" name="name" required value="<?=e($_POST['name']??'')?>"
                       class="w-full bg-white shadow-sm dark:shadow-none dark:bg-white/5 border border-slate-200 dark:border-white/10 rounded-xl px-4 py-3 text-slate-900 dark:text-white focus:border-brand-primary outline-none transition-all">
              </div>
              <div class="space-y-2">
                <label class="text-[10px] font-bold uppercase tracking-widest text-slate-600 dark:text-slate-500 px-1">Email Address *</label>
                <input type="email" name="email" required
                       class="w-full bg-white shadow-sm dark:shadow-none dark:bg-white/5 border border-slate-200 dark:border-white/10 rounded-xl px-4 py-3 text-slate-900 dark:text-white focus:border-brand-primary outline-none transition-all">
              </div>
            </div>
            <div class="space-y-2">
              <label class="text-[10px] font-bold uppercase tracking-widest text-slate-600 dark:text-slate-500 px-1">Subject</label>
              <input type="text" name="subject"
                     class="w-full bg-white shadow-sm dark:shadow-none dark:bg-white/5 border border-slate-200 dark:border-white/10 rounded-xl px-4 py-3 text-slate-900 dark:text-white focus:border-brand-primary outline-none transition-all">
            </div>
            <div class="space-y-2">
              <label class="text-[10px] font-bold uppercase tracking-widest text-slate-600 dark:text-slate-500 px-1">Your Message *</label>
              <textarea name="message" required rows="5"
                        class="w-full bg-white shadow-sm dark:shadow-none dark:bg-white/5 border border-slate-200 dark:border-white/10 rounded-xl px-4 py-3 text-slate-900 dark:text-white focus:border-brand-primary outline-none transition-all"></textarea>
            </div>
            <button type="submit" 
                    class="w-full bg-brand-primary hover:bg-yellow-600 text-brand-dark py-4 rounded-xl font-bold uppercase tracking-widest text-sm transition-all active:scale-[0.98]">
              Send Message
            </button>
          </form>
        </div>
      </div>

      <!-- Contact Info -->
      <div class="space-y-12 order-1 lg:order-2">
        <div class="reveal active">
          <h2 class="text-3xl font-display font-bold uppercase tracking-tight mb-4">Official <span class="text-brand-primary">Channels</span></h2>
          <p class="text-slate-600 dark:text-slate-400 text-lg leading-relaxed max-w-md">For official competition inquiries, technical support, or school registration help.</p>
        </div>

        <div class="grid gap-8">
          <?php
          $items = [
            ['icon' => 'mail', 'label' => 'General Inquiry', 'value' => cfg('contact_email')],
            ['icon' => 'phone', 'label' => 'Support Line', 'value' => cfg('contact_phone')],
            ['icon' => 'map-pin', 'label' => 'Secretariat', 'value' => cfg('contact_address')],
          ];
          foreach ($items as $item):
          ?>
            <div class="flex items-start space-x-6 reveal active">
              <div class="w-14 h-14 rounded-2xl bg-brand-primary/10 border border-brand-primary/20 flex items-center justify-center text-brand-primary">
                <i data-lucide="<?= $item['icon'] ?>" class="w-6 h-6"></i>
              </div>
              <div>
                <div class="text-[10px] font-bold uppercase tracking-[0.2em] text-slate-600 dark:text-slate-500 mb-1"><?= $item['label'] ?></div>
                <div class="text-xl font-bold text-slate-900 dark:text-white"><?= nl2br(e($item['value'])) ?></div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="p-8 rounded-3xl bg-brand-primary/5 border border-brand-primary/10 reveal active">
          <h4 class="font-display font-bold uppercase text-brand-primary mb-2">Office Hours</h4>
          <p class="text-sm text-slate-600 dark:text-slate-400">Monday — Friday: 8:00 AM - 5:00 PM<br>Saturday: 9:00 AM - 1:00 PM</p>
        </div>
      </div>
    </div>
  </section>
</main>

<?php include __DIR__ . '/includes/footer.php';?>
