<?php
// Check if the Blog page already exists to avoid duplicates
$page_title = 'Blog'; // Change to 'News' if preferred
$existing_page = get_page_by_title($page_title);

if (!$existing_page) {
    // Post status and options
    $post = array(
        'comment_status' => 'closed',
        'ping_status' => 'closed',
        'post_author' => 1,
        'post_date' => date('Y-m-d H:i:s'),
        'post_name' => 'blog', // Slug: change to 'news' if preferred
        'post_status' => 'publish',
        'post_title' => $page_title,
        'post_type' => 'page',
    );

    // Insert page and save the ID
    $new_page_id = wp_insert_post($post, false);

    if ($new_page_id && !is_wp_error($new_page_id)) {
        // Default template (page.php) is used automatically, so no need to set _wp_page_template
        // Set as Posts Page
        update_option('show_on_front', 'page'); // Ensure a page-based front page setup
        update_option('page_for_posts', $new_page_id); // Set as Posts Page
    } else {
        // Log error if page creation fails
        error_log('Failed to create Blog page: ' . (is_wp_error($new_page_id) ? $new_page_id->get_error_message() : 'Unknown error'));
    }
} else {
    // If page exists, ensure it's set as Posts Page
    update_option('show_on_front', 'page');
    update_option('page_for_posts', $existing_page->ID);
}