<?php
function my_theme_enqueue_assets() {
    // Path to the Vite manifest.json
    $manifest_path = get_template_directory() . '/.vite/manifest.json';

    if (!file_exists($manifest_path)) {
        return; // Manifest not found
    }

    $manifest = json_decode(file_get_contents($manifest_path), true);

    // The entry you used in Vite (index.html)
    $entry = 'index.html';

    if (!isset($manifest[$entry])) {
        return; // Entry not found
    }

    // Enqueue CSS files safely
    foreach ($manifest[$entry]['css'] ?? [] as $css) {
        $css_path = get_template_directory() . '/' . $css;
        if (file_exists($css_path)) {
            wp_enqueue_style(
                'react-' . basename($css),
                get_template_directory_uri() . '/' . $css,
                [],
                filemtime($css_path)
            );
        }
    }

    // Enqueue JS file safely
    $js_file = $manifest[$entry]['file'] ?? '';
    if ($js_file) {
        $js_path = get_template_directory() . '/' . $js_file;
        if (file_exists($js_path)) {
            wp_enqueue_script(
                'react-' . basename($js_file),
                get_template_directory_uri() . '/' . $js_file,
                [],
                filemtime($js_path),
                true
            );
        }
    }
}
add_action('wp_enqueue_scripts', 'my_theme_enqueue_assets');

// Add type="module" to React JS scripts
add_filter('script_loader_tag', function($tag, $handle, $src) {
    if (strpos($handle, 'react-') === 0) {
        return '<script type="module" src="' . esc_url($src) . '"></script>';
    }
    return $tag;
}, 10, 3);