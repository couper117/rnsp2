<?php
$files = [
    'C:\Users\recon\Downloads\RNSP_FINAL_v4 (1)\rnsp2\includes\footer.php',
    'C:\Users\recon\Downloads\RNSP_FINAL_v4 (1)\rnsp2\akc3\includes\footer.php',
];

$theme_replacements = [
    'bg-brand-dark ' => 'bg-slate-50 dark:bg-brand-dark ',
    'text-white' => 'text-slate-900 dark:text-white',
    'bg-white/5 ' => 'bg-white shadow dark:shadow-none dark:bg-white/5 ',
    'border-white/10 ' => 'border-slate-200 dark:border-white/10 ',
    'border-white/5 ' => 'border-slate-200 dark:border-white/5 ',
    'text-slate-400' => 'text-slate-600 dark:text-slate-400',
    'text-slate-200' => 'text-slate-800 dark:text-slate-200',
    'text-slate-500' => 'text-slate-600 dark:text-slate-500',
];

$trans = [
    '>Platform<' => '><?= t("platform", "Platform") ?><',
    '>Sports<' => '><?= t("sports", "Sports") ?><',
    '>Staff Portal<' => '><?= t("staff_portal", "Staff Portal") ?><',
    '>Management Login<' => '><?= t("management_login", "Management Login") ?><',
    '>Information<' => '><?= t("information", "Information") ?><',
    '>Competition<' => '><?= t("competition", "Competition") ?><',
    '>Staff Only<' => '><?= t("staff_only", "Staff Only") ?><',
    '>Admin Login<' => '><?= t("admin_login", "Admin Login") ?><',
    '>Active<' => '><?= t("active", "Active") ?><',
    '>System Online<' => '><?= t("system_online", "System Online") ?><',
];

foreach ($files as $file) {
    if (!file_exists($file)) continue;
    $content = file_get_contents($file);
    $original = $content;
    
    // Apply theme replacements safely
    $content = preg_replace_callback('/class="([^"]+)"/', function($m) {
        $cls = $m[1];
        if (strpos($cls, 'dark:bg-') === false && strpos($cls, 'dark:text-') === false) {
            $cls = preg_replace('/\bbg-brand-dark\b/', 'bg-slate-50 dark:bg-brand-dark', $cls);
            $cls = preg_replace('/\bbg-white\/5\b/', 'bg-white shadow-sm dark:shadow-none dark:bg-white/5', $cls);
            $cls = preg_replace('/\bborder-white\/5\b/', 'border-slate-200 dark:border-white/5', $cls);
            $cls = preg_replace('/\bborder-white\/10\b/', 'border-slate-200 dark:border-white/10', $cls);
            $cls = preg_replace('/\btext-slate-400\b/', 'text-slate-600 dark:text-slate-400', $cls);
            $cls = preg_replace('/\btext-slate-500\b/', 'text-slate-600 dark:text-slate-500', $cls);
            $cls = preg_replace('/\btext-slate-200\b/', 'text-slate-800 dark:text-slate-200', $cls);
            
            if (strpos($cls, 'bg-brand-primary') === false && 
                strpos($cls, 'bg-brand-primary') === false && 
                strpos($cls, 'bg-green-500') === false) {
                $cls = preg_replace('/\btext-white\b/', 'text-slate-900 dark:text-white', $cls);
            }
        }
        return 'class="' . $cls . '"';
    }, $content);
    
    // Apply translations
    foreach ($trans as $search => $replace) {
         if (!str_contains($content, $replace)) {
             $content = str_replace($search, $replace, $content);
         }
    }
    
    // Translate the footer links arrays in PHP manually
    if (str_contains($file, 'rnsp2\includes\footer.php')) {
        $content = str_replace(
            "'index.php' => 'Home',", 
            "'index.php' => t('home', 'Home'),"
        , $content);
        $content = str_replace(
            "'sports.php' => 'All Sports',", 
            "'sports.php' => t('all_sports', 'All Sports'),"
        , $content);
        $content = str_replace(
            "'leagues.php' => 'Leagues',", 
            "'leagues.php' => t('leagues', 'Leagues'),"
        , $content);
        $content = str_replace(
            "'fixtures.php' => 'Fixtures',", 
            "'fixtures.php' => t('fixtures', 'Fixtures'),"
        , $content);
        $content = str_replace(
            "'results.php' => 'Results',", 
            "'results.php' => t('results', 'Results'),"
        , $content);
        $content = str_replace(
            "'news.php' => 'News',", 
            "'news.php' => t('news', 'News'),"
        , $content);
        $content = str_replace(
            "'team/register.php' => 'Register a Team',", 
            "'team/register.php' => t('register', 'Register a Team'),"
        , $content);
    }
    
    if (str_contains($file, 'akc3\includes\footer.php')) {
        $content = str_replace(
            "'index.php' => 'Home',", 
            "'index.php' => t('home', 'Home'),"
        , $content);
        $content = str_replace(
            "'about.php' => 'About KC',", 
            "'about.php' => t('about', 'About KC'),"
        , $content);
        $content = str_replace(
            "'schools.php' => 'Participating Schools',", 
            "'schools.php' => t('schools', 'Participating Schools'),"
        , $content);
        $content = str_replace(
            "'fixtures.php' => 'Match Schedule',", 
            "'fixtures.php' => t('fixtures', 'Match Schedule'),"
        , $content);
        $content = str_replace(
            "'results.php' => 'Match Results',", 
            "'results.php' => t('results', 'Match Results'),"
        , $content);
        $content = str_replace(
            "'standings.php' => 'Leagues & Standings',", 
            "'standings.php' => t('standings', 'Leagues & Standings'),"
        , $content);
    }
    
    if ($content !== $original) {
        file_put_contents($file, $content);
        echo "Updated footer: " . basename($file) . " in " . dirname($file) . "\n";
    }
}
echo "Footer fix complete.\n";
?>