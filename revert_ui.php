<?php
$dirs = [
    'C:\Users\recon\Downloads\RNSP_FINAL_v4 (1)\rnsp2',
    'C:\Users\recon\Downloads\RNSP_FINAL_v4 (1)\rnsp2\akc3',
];

$theme_replacements = [
    'bg-brand-dark ' => 'bg-brand-dark ',
    'bg-brand-dark"' => 'bg-brand-dark"',
    'bg-brand-dark/' => 'bg-brand-dark/',
    'text-white' => 'text-white',
    'bg-white/5 ' => 'bg-white/5 ',
    'bg-white/5"' => 'bg-white/5"',
    'border-white/5 ' => 'border-white/5 ',
    'border-white/5"' => 'border-white/5"',
    'border-white/10 ' => 'border-white/10 ',
    'border-white/10"' => 'border-white/10"',
    'text-slate-400' => 'text-slate-400',
    'text-slate-300' => 'text-slate-300',
    'text-slate-200' => 'text-slate-200',
    'bg-brand-dark/50' => 'bg-brand-dark/50',
    'bg-brand-primary/5' => 'bg-brand-primary/5',
    'bg-brand-primary/5' => 'bg-brand-primary/5',
    'bg-brand-primary/10' => 'bg-brand-primary/10',
];

foreach ($dirs as $dir) {
    if (!is_dir($dir)) continue;
    $files = glob($dir . '/*.php');
    foreach ($files as $file) {
        $content = file_get_contents($file);
        $original = $content;
        
        foreach ($theme_replacements as $search => $replace) {
            $content = str_replace($search, $replace, $content);
        }
        
        if ($content !== $original) {
            file_put_contents($file, $content);
            echo "Reverted: " . basename($file) . "\n";
        }
    }
}
echo "Revert complete.\n";
?>