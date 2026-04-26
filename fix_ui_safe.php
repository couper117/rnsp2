<?php
$dirs = [
    'C:\Users\recon\Downloads\RNSP_FINAL_v4 (1)\rnsp2',
    'C:\Users\recon\Downloads\RNSP_FINAL_v4 (1)\rnsp2\akc3',
];

foreach ($dirs as $dir) {
    if (!is_dir($dir)) continue;
    $files = glob($dir . '/*.php');
    foreach ($files as $file) {
        $content = file_get_contents($file);
        $original = $content;
        
        // Match class="..." attributes
        $content = preg_replace_callback('/class="([^"]+)"/', function($m) {
            $cls = $m[1];
            
            // Only process if it doesn't already have dark: classes (to prevent double replacing)
            if (strpos($cls, 'dark:bg-') === false && strpos($cls, 'dark:text-') === false) {
                $cls = preg_replace('/\bbg-brand-dark\b/', 'bg-slate-50 dark:bg-brand-dark', $cls);
                $cls = preg_replace('/\bbg-white\/5\b/', 'bg-white shadow-sm dark:shadow-none dark:bg-white/5', $cls);
                $cls = preg_replace('/\bborder-white\/5\b/', 'border-slate-200 dark:border-white/5', $cls);
                $cls = preg_replace('/\bborder-white\/10\b/', 'border-slate-200 dark:border-white/10', $cls);
                $cls = preg_replace('/\btext-slate-400\b/', 'text-slate-600 dark:text-slate-400', $cls);
                $cls = preg_replace('/\btext-slate-500\b/', 'text-slate-600 dark:text-slate-500', $cls);
                
                // Replace text-white ONLY IF the class doesn't contain a primary colored background
                if (strpos($cls, 'bg-brand-primary') === false && 
                    strpos($cls, 'bg-brand-primary') === false && 
                    strpos($cls, 'bg-green-500') === false) {
                    $cls = preg_replace('/\btext-white\b/', 'text-slate-900 dark:text-white', $cls);
                }
            }
            return 'class="' . $cls . '"';
        }, $content);
        
        if ($content !== $original) {
            file_put_contents($file, $content);
            echo "Updated UI classes: " . basename($file) . "\n";
        }
    }
}
echo "UI Fix complete.\n";
?>