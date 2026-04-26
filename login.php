<?php
require_once __DIR__ . '/config.php';
if (logged_in()) {
  if (is_any_admin()) go(url('admin/dashboard'));
  elseif (is_team_mgr()) go(url('team/dashboard'));
  else go(url('index'));
}
$err = '';
$back = $_GET['back'] ?? '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  csrf_check();
  $u=trim($_POST['username']??''); $p=trim($_POST['password']??'');
  if ($u&&$p&&$conn) {
    $ph = hash('sha256',$p);
    $r = mysqli_query($conn,"SELECT * FROM users WHERE (username='".esc($u)."' OR email='".esc($u)."') AND password='$ph' AND active=1 LIMIT 1");
    if ($r && $row = mysqli_fetch_assoc($r)) {
      $_SESSION['rnsp_uid']  = $row['id'];
      $_SESSION['rnsp_role'] = $row['role'];
      $_SESSION['user_name'] = $row['name'] ?? $row['username'];
      mysqli_query($conn,"UPDATE users SET last_login=NOW() WHERE id=".(int)$row['id']);
      log_act('Login','Public login','auth');
      if ($row['role']==='league_admin'||$row['role']==='superadmin') go(url('admin/dashboard'));
      elseif ($row['role']==='team_manager') go(url('team/dashboard'));
      else go($back ?: url('index'));
    }
  }
  $err = t('invalid_credentials','Invalid credentials. Please try again.');
}
$page_title = t('login','Login') . ' — ' . cfg('site_name', SITE_NAME);
$page_class = 'min-h-screen';
include __DIR__.'/includes/header.php';
?>

<main class="flex-1 flex items-center justify-center px-4 py-24">
  <div class="w-full max-w-md">
    <!-- Login Card -->
    <div class="glass-card rounded-3xl p-8 md:p-10 fade-in">
      <!-- Header -->
      <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-brand-primary/10 mb-4">
          <i data-lucide="shield-check" class="w-8 h-8 text-brand-primary"></i>
        </div>
        <h1 class="text-2xl font-display font-bold uppercase tracking-tight"><?= t('login','Sign In') ?></h1>
        <p class="text-slate-500 dark:text-slate-400 text-sm mt-1"><?= t('admin_login_desc','League admins & team managers') ?></p>
      </div>

      <!-- Error Alert -->
      <?php if ($err): ?>
      <div class="alert alert-error mb-6" role="alert">
        <i data-lucide="alert-circle" class="w-5 h-5 flex-shrink-0"></i>
        <span><?= e($err) ?></span>
      </div>
      <?php endif; ?>

      <!-- Form -->
      <form method="POST" x-data="{ loading: false }" @submit="loading = true">
        <?= csrf_field() ?>
        <div class="space-y-5">
          <div>
            <label for="username" class="form-label"><?= t('username_email','Username or Email') ?></label>
            <input
              id="username"
              name="username"
              type="text"
              class="form-input"
              required
              autofocus
              placeholder="<?= t('enter_username','Enter username or email') ?>"
              autocomplete="username"
            >
          </div>
          <div>
            <label for="password" class="form-label"><?= t('password','Password') ?></label>
            <input
              id="password"
              name="password"
              type="password"
              class="form-input"
              required
              placeholder="<?= t('enter_password','Enter your password') ?>"
              autocomplete="current-password"
            >
          </div>
          <button
            type="submit"
            class="w-full bg-brand-primary hover:bg-red-600 text-white font-bold py-3 px-6 rounded-xl transition-all hover:-translate-y-0.5 active:scale-[0.98] flex items-center justify-center gap-2"
            :class="loading ? 'opacity-70 cursor-not-allowed' : ''"
            :disabled="loading"
          >
            <span x-show="loading" class="spinner spinner-sm"></span>
            <span x-show="!loading"><i data-lucide="log-in" class="w-4 h-4 inline mr-1"></i></span>
            <span x-text="loading ? '<?= t('signing_in','Signing in...') ?>' : '<?= t('login','Sign In') ?>'"></span>
          </button>
        </div>
      </form>

      <!-- Register Link -->
      <div class="text-center mt-6 pt-6 border-t border-slate-200 dark:border-white/10">
        <p class="text-sm text-slate-500 dark:text-slate-400">
          <?= t('no_account','No account?') ?>
          <a href="<?= e(url('team/register')) ?>" class="font-semibold text-brand-primary hover:text-red-600 transition-colors">
            <?= t('register_team','Register your team') ?>
          </a>
        </p>
      </div>
    </div>

    <!-- Back to Site -->
    <div class="text-center mt-6">
      <a href="<?= e(url('index')) ?>" class="text-sm text-slate-500 hover:text-brand-primary transition-colors inline-flex items-center gap-1">
        <i data-lucide="arrow-left" class="w-4 h-4"></i>
        <?= t('back_to_site','Back to site') ?>
      </a>
    </div>
  </div>
</main>

<script>
  lucide.createIcons();
</script>

<?php include __DIR__.'/includes/footer.php'; ?>
