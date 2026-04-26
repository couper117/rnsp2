<?php
require_once __DIR__ . '/config.php';
$page_title = 'News — RNSP';
$view_id = (int)($_GET['id'] ?? 0);
if ($view_id && $conn) {
  $r = mysqli_query($conn,"SELECT n.*,sp.name sname FROM news n LEFT JOIN sports sp ON sp.id=n.sport_id WHERE n.id=$view_id AND n.published=1 LIMIT 1");
  $article = $r ? mysqli_fetch_assoc($r) : null;
  if ($article) { mysqli_query($conn,"UPDATE news SET views=views+1 WHERE id=$view_id"); $page_title = e($article['title']).' — RNSP'; }
} else $article = null;
$news = [];
if ($conn) {
  $r = mysqli_query($conn,"SELECT n.*,sp.name sname FROM news n LEFT JOIN sports sp ON sp.id=n.sport_id WHERE n.published=1 ORDER BY n.featured DESC, n.created_at DESC LIMIT 20");
  if ($r) while ($row = mysqli_fetch_assoc($r)) $news[] = $row;
}
include __DIR__.'/includes/header.php';
?>

<main class="py-12 bg-slate-50 dark:bg-brand-dark min-h-screen">
  <div class="container mx-auto px-4 mb-12">
    <?php if ($article): ?>
      <nav class="flex items-center space-x-2 text-[10px] font-bold uppercase tracking-widest text-slate-600 dark:text-slate-500 mb-8">
        <a href="<?= BASE_URL ?>" class="hover:text-slate-900 dark:text-white transition-colors">Home</a>
        <i data-lucide="chevron-right" class="w-3 h-3"></i>
        <a href="news.php" class="hover:text-slate-900 dark:text-white transition-colors">News</a>
        <i data-lucide="chevron-right" class="w-3 h-3"></i>
        <span class="text-slate-300">Article</span>
      </nav>
    <?php else: ?>
      <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div>
          <div class="text-brand-primary font-bold uppercase tracking-widest text-xs mb-2">Latest Updates</div>
          <h1 class="text-5xl font-display font-bold uppercase tracking-tighter">Sports <span class="text-brand-primary">News</span></h1>
        </div>
        <nav class="flex items-center space-x-2 text-xs font-bold uppercase tracking-widest text-slate-600 dark:text-slate-500">
          <a href="<?= BASE_URL ?>" class="hover:text-slate-900 dark:text-white transition-colors">Home</a>
          <i data-lucide="chevron-right" class="w-3 h-3"></i>
          <span class="text-slate-300">News</span>
        </nav>
      </div>
    <?php endif; ?>
  </div>

  <section class="container mx-auto px-4 pb-24">
    <?php if ($article): ?>
      <div class="max-w-4xl mx-auto">
        <div class="mb-12 reveal active">
          <div class="flex items-center space-x-4 mb-6">
            <span class="px-2.5 py-0.5 bg-brand-primary text-white text-[10px] font-bold uppercase rounded"><?= e($article['sname'] ?? $article['category']) ?></span>
            <span class="text-[10px] font-bold uppercase tracking-widest text-slate-600 dark:text-slate-500"><?= date('d M Y', strtotime($article['created_at'])) ?></span>
          </div>
          <h1 class="text-4xl md:text-6xl font-display font-bold uppercase tracking-tight leading-none text-slate-900 dark:text-white mb-8">
            <?= e($article['title']) ?>
          </h1>
          
          <?php if ($article['cover_image']): ?>
            <div class="rounded-3xl overflow-hidden shadow-2xl mb-12 aspect-video relative">
              <img src="<?= UPLOAD_URL ?>gallery/<?= e($article['cover_image']) ?>" class="w-full h-full object-cover">
              <div class="absolute inset-0 bg-gradient-to-t from-brand-dark/50 to-transparent"></div>
            </div>
          <?php endif; ?>

          <div class="prose prose-invert prose-lg max-w-none prose-p:text-slate-600 dark:text-slate-400 prose-p:leading-relaxed prose-headings:font-display prose-headings:uppercase prose-headings:tracking-tight">
            <?= $article['body'] ?>
          </div>

          <div class="mt-16 pt-12 border-t border-slate-200 dark:border-white/5">
            <a href="news.php" class="inline-flex items-center space-x-3 text-slate-600 dark:text-slate-500 hover:text-brand-primary transition-colors font-bold uppercase tracking-widest text-xs">
              <i data-lucide="arrow-left" class="w-4 h-4"></i>
              <span>Back to all news</span>
            </a>
          </div>
        </div>
      </div>
    <?php else: ?>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php foreach ($news as $n): ?>
          <a href="news.php?id=<?= $n['id'] ?>" class="glass-card group flex flex-col h-full rounded-3xl overflow-hidden">
            <div class="aspect-video relative overflow-hidden bg-white shadow-sm dark:shadow-none dark:bg-white/5">
              <?php if ($n['cover_image']): ?>
                <img src="<?= UPLOAD_URL ?>gallery/<?= e($n['cover_image']) ?>" alt="" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
              <?php else: ?>
                <div class="w-full h-full flex items-center justify-center group-hover:scale-110 transition-transform duration-700"><i data-lucide="newspaper" class="w-12 h-12 text-slate-400 opacity-50"></i></div>
              <?php endif; ?>
              <div class="absolute top-4 left-4">
                <span class="px-2 py-0.5 bg-brand-primary text-white text-[9px] font-bold uppercase rounded"><?= e($n['sname'] ?? $n['category']) ?></span>
              </div>
            </div>
            <div class="p-8 flex-1 flex flex-col">
              <div class="text-[10px] font-bold text-slate-600 dark:text-slate-500 uppercase tracking-widest mb-4"><?= date('d M Y', strtotime($n['created_at'])) ?></div>
              <h3 class="text-xl font-bold leading-tight group-hover:text-brand-primary transition-colors mb-4 line-clamp-2"><?= e($n['title']) ?></h3>
              <p class="text-slate-600 dark:text-slate-500 text-sm line-clamp-3 mb-6"><?= e(strip_tags($n['excerpt'] ?? $n['body'])) ?></p>
              <div class="mt-auto flex items-center text-[10px] font-bold uppercase tracking-widest text-slate-600 dark:text-slate-400 group-hover:text-slate-900 dark:text-white transition-colors">
                <span><?= t("read_article", "Read Article") ?></span>
                <i data-lucide="arrow-right" class="w-4 h-4 ml-2 group-hover:translate-x-2 transition-transform"></i>
              </div>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>
</main>

<?php include __DIR__.'/includes/footer.php'; ?>
