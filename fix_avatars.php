<?php
$dirs = [
    'C:\Users\recon\Downloads\RNSP_FINAL_v4 (1)\rnsp2',
    'C:\Users\recon\Downloads\RNSP_FINAL_v4 (1)\rnsp2\akc3',
];

function processDir($dir) {
    $files = glob($dir . '/*');
    foreach ($files as $file) {
        if (is_dir($file)) {
            processDir($file);
        } else if (pathinfo($file, PATHINFO_EXTENSION) === 'php') {
            $content = file_get_contents($file);
            $original = $content;
            
            // Replaces instances of user initials logic with a lucide icon
            $content = preg_replace('/<\?=\s*strtoupper\(substr\([^,]+,\s*0\s*,\s*[12]\)\)\s*\?>/', '', $content);
            $content = preg_replace('/<\?=\s*e\(\$_ini\)\s*\?>/', '', $content);
            $content = preg_replace('/', $content);

            // Replaces "bg-brand-primary/10" and inline stylings of avatars to center the icon better
            if (preg_match('/class="av"/', $content)) {
                $content = str_replace('', '', $content);
            }
            
            if ($content !== $original) {
                file_put_contents($file, $content);
                echo "Replaced user avatars in: " . str_replace('C:\Users\recon\Downloads\RNSP_FINAL_v4 (1)\rnsp2\\', '', $file) . "\n";
            }
        }
    }
}

foreach ($dirs as $d) {
    processDir($d);
}

echo "Avatar fix complete.\n";
?>