<?php
$dirs = [
    'C:\Users\recon\Downloads\RNSP_FINAL_v4 (1)\rnsp2',
    'C:\Users\recon\Downloads\RNSP_FINAL_v4 (1)\rnsp2\akc3',
];

$replacements = [
    "bg-[url('<?= UPLOAD_URL ?>hero.jpg')] bg-cover bg-center opacity-40" => "bg-[url('<?= UPLOAD_URL ?>hero.jpg')] bg-cover bg-center opacity-40",
    "bg-[url('<?= UPLOAD_URL ?>hero.jpg')] bg-cover bg-center opacity-30" => "bg-[url('<?= UPLOAD_URL ?>hero.jpg')] bg-cover bg-center opacity-30",
    '<i data-lucide="shield" class="w-10 h-10 text-slate-400"></i>' => '<i data-lucide="shield" class="w-10 h-10 text-slate-400"></i>',
    '<i data-lucide="school" class="w-8 h-8 text-slate-400"></i>' => '<i data-lucide="school" class="w-8 h-8 text-slate-400"></i>',
    '<i data-lucide="shield" class="w-5 h-5 text-slate-400"></i>' => '<i data-lucide="shield" class="w-5 h-5 text-slate-400"></i>',
    '<i data-lucide="trophy" class="w-8 h-8 text-brand-primary"></i>' => '<i data-lucide="trophy" class="w-8 h-8 text-brand-primary"></i>',
    '<div class="w-full h-full flex items-center justify-center group-hover:scale-110 transition-transform duration-700"><i data-lucide="newspaper" class="w-12 h-12 text-slate-400 opacity-50"></i></div>' => '<div class="w-full h-full flex items-center justify-center group-hover:scale-110 transition-transform duration-700"><i data-lucide="newspaper" class="w-12 h-12 text-slate-400 opacity-50"></i></div>',
];

foreach ($dirs as $dir) {
    if (!is_dir($dir)) continue;
    $files = glob($dir . '/*.php');
    foreach ($files as $file) {
        $content = file_get_contents($file);
        $original = $content;
        
        foreach ($replacements as $search => $replace) {
             $content = str_replace($search, $replace, $content);
        }
        
        if ($content !== $original) {
            file_put_contents($file, $content);
            echo "Updated images/icons: " . basename($file) . "\n";
        }
    }
}
echo "Image and Icon update complete.\n";
?>