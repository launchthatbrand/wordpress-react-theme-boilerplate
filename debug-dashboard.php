<?php
/**
 * Debug Dashboard Loading
 * 
 * Add this temporarily to page-dashboard.php right after wp_head() to debug
 */

// Add after line 25: <?php wp_head(); ?>

echo '<script>';
echo 'console.log("=== DASHBOARD DEBUG ===");';
echo 'console.log("Page Template:", "' . get_page_template_slug() . '");';
echo 'console.log("Page ID:", ' . get_the_ID() . ');';
echo 'console.log("Page Slug:", "' . get_post_field( 'post_name', get_the_ID() ) . '");';
echo 'console.log("themeBoilerplateData:", window.themeBoilerplateData);';
echo 'console.log("Dashboard Root:", document.getElementById("dashboard-root"));';
echo 'console.log("Scripts loaded:", Array.from(document.scripts).map(s => s.src));';
echo '</script>';

