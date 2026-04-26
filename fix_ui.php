<?php
$dirs = [
    'C:\Users\recon\Downloads\RNSP_FINAL_v4 (1)\rnsp2',
    'C:\Users\recon\Downloads\RNSP_FINAL_v4 (1)\rnsp2\akc3',
];

$theme_replacements = [
    'bg-brand-dark ' => 'bg-brand-dark ',
    'bg-brand-dark"' => 'bg-brand-dark"',
    'bg-white/5 ' => 'bg-white/5 ',
    'bg-white/5"' => 'bg-white/5"',
    'text-white' => 'text-slate-900 dark:text-white',
    'border-white/5 ' => 'border-white/5 ',
    'border-white/5"' => 'border-white/5"',
    'border-white/10 ' => 'border-white/10 ',
    'border-white/10"' => 'border-slate-200 dark:border-white/10"',
    'text-slate-400' => 'text-slate-600 dark:text-slate-400',
    'text-slate-300' => 'text-slate-700 dark:text-slate-300',
    'text-slate-200' => 'text-slate-800 dark:text-slate-200',
    'bg-slate-50 dark:bg-brand-dark/50' => 'bg-slate-100 dark:bg-slate-50 dark:bg-brand-dark/50',
    'bg-brand-primary/5' => 'bg-red-100 dark:bg-brand-primary/5',
    'bg-brand-primary/5' => 'bg-yellow-100 dark:bg-brand-primary/5',
    'bg-brand-primary/10' => 'bg-brand-primary/10',
];

$trans = [
    '>Live Scores<' => '><?= t("live_scores", "Live Scores") ?><',
    '>Match Results<' => '><?= t("match_results", "Match Results") ?><',
    '>All Sports<' => '><?= t("all_sports", "All Sports") ?><',
    '>Standings<' => '><?= t("standings", "Standings") ?><',
    '>Teams<' => '><?= t("teams", "Teams") ?><',
    '>Players<' => '><?= t("players", "Players") ?><',
    '>View All<' => '><?= t("view_all", "View All") ?><',
    '>Read Article<' => '><?= t("read_article", "Read Article") ?><',
    '>Send Message<' => '><?= t("send_message", "Send Message") ?><',
    '>Contact Us<' => '><?= t("contact_us", "Contact Us") ?><',
    '>Filter<' => '><?= t("filter", "Filter") ?><',
    '>Clear<' => '><?= t("clear", "Clear") ?><',
    '>Dashboard<' => '><?= t("dashboard", "Dashboard") ?><',
];

foreach ($dirs as $dir) {
    if (!is_dir($dir)) continue;
    $files = glob($dir . '/*.php');
    foreach ($files as $file) {
        $content = file_get_contents($file);
        $original = $content;
        
        // Prevent double replacing
        foreach ($theme_replacements as $search => $replace) {
            if (!str_contains($content, 'dark:' . trim(explode(' ', $search)[0]))) {
                $content = str_replace('class="' . trim($search) . '"', 'class="' . trim($replace) . '"', $content);
                $content = str_replace('class="' . trim($search) . ' ', 'class="' . trim($replace) . ' ', $content);
                $content = str_replace(' ' . $search . ' ', ' ' . $replace . ' ', $content);
                $content = str_replace(' ' . $search . '"', ' ' . $replace . '"', $content);
            }
        }
        
        foreach ($trans as $search => $replace) {
             if (!str_contains($content, $replace)) {
                 $content = str_replace($search, $replace, $content);
             }
        }
        
        if ($content !== $original) {
            file_put_contents($file, $content);
            echo "Updated: " . basename($file) . "\n";
        }
    }
}
echo "Theme and Trans update complete.\n";
?>