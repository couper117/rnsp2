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
            
            // 1. Remove Player Photos (IMG tags pointing to players subdir)
            $content = preg_replace('/<img[^>]+UPLOAD_URL[^>]+players\/[^>]+>/i', '', $content);
            $content = preg_replace('/<img[^>]+UPLOAD_PATH[^>]+players\/[^>]+>/i', '', $content);
            
            // 2. Remove User Icons (Lucide user icons)
            $content = preg_replace('/<i data-lucide="user"[^>]*><\/i>/i', '', $content);
            
            // 3. Remove Player Avatar divs
            $content = preg_replace('/<div class="player-avatar"[^>]*>.*?<\/div>/is', '', $content);
            $content = preg_replace('/<div class="av"[^>]*>.*?<\/div>/is', '', $content);
            $content = preg_replace('/<div class="sb-avatar"[^>]*>.*?<\/div>/is', '', $content);

            // 4. Remove any remaining emoji characters (broad range)
            $content = preg_replace('/[\x{1F300}-\x{1F64F}\x{1F680}-\x{1F6FF}\x{2600}-\x{26FF}\x{2700}-\x{27BF}\x{1F900}-\x{1F9FF}\x{1F1E6}-\x{1F1FF}]/u', '', $content);
            
            if ($content !== $original) {
                file_put_contents($file, $content);
                echo "Cleaned (removed users/emojis): " . str_replace('C:\Users\recon\Downloads\RNSP_FINAL_v4 (1)\rnsp2\\', '', $file) . "\n";
            }
        }
    }
}

foreach ($dirs as $d) {
    processDir($d);
}

echo "Cleanup complete.\n";
?>