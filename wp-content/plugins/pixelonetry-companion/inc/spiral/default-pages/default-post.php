<?php
$MediaId = get_option('ella_media_id');
$content = '<p>Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Phasellus hendrerit. Pellentesque aliquet nibh nec urna. In nisi neque, aliquet vel, dapibus id, mattis vel, nisi. Sed pretium, ligula sollicitudin laoreet viverra.</p>';

$postData = array(
    array(
        'post_title' => 'How To Get Fashion Feaures?',
        'post_status' => 'publish',
        'post_content' => $content,
        'post_author' => 1,
        'post_type' => 'post',
        'post_category' => array(1, 16),
        'tax_input' => array(
            'post_tag' => array('Lifestyle')
        ),
    ),
    array(
        'post_title' => 'What the is Fashion?',
        'post_status' => 'publish',
        'post_content' => $content,
        'post_author' => 1,
        'post_type' => 'post',
        'post_category' => array(1, 16, 17),
        'tax_input' => array(
            'post_tag' => array('Fashion')
        ),
    ),
    array(
        'post_title' => 'Why We Use Fashion?',
        'post_status' => 'publish',
        'post_content' => $content,
        'post_author' => 1,
        'post_type' => 'post',
        'post_category' => array(1, 16, 18),
        'tax_input' => array(
            'post_tag' => array('Lifestyle')
        ),
    ),
);

kses_remove_filters();
foreach ($postData as $i => $postData1) {
    $id = wp_insert_post($postData1);
    if ($id && !is_wp_error($id)) {
        set_post_thumbnail($id, $MediaId[$i + 1]);
    } else {
        error_log('Failed to insert post: ' . ($id instanceof WP_Error ? $id->get_error_message() : 'Unknown error'));
    }
}
kses_init_filters();