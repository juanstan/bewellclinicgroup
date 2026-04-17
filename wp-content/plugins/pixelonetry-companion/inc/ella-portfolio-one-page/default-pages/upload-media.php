<?php
$theme = wp_get_theme(); // Get current theme
$theme_name = $theme->name;

// Determine logo and blog image paths
if ( in_array($theme_name, ['Lora Lite One Page', 'Lora Business One Page']) ) {
    $logo_path = get_stylesheet_directory_uri() . '/images/logo.png';
    $image_base = get_stylesheet_directory_uri() . '/images';
} elseif ( 'Ella Corporate' === $theme_name ) {
    $logo_path = get_stylesheet_directory_uri() . '/img/header_logo_dark.png';
    $image_base = get_stylesheet_directory_uri() . '/img';
} else {
    $logo_path = get_stylesheet_directory_uri() . '/img/header_logo.png';
    $image_base = get_stylesheet_directory_uri() . '/img';
}

// List of images to upload
$images = [
    $logo_path,
    $image_base . '/blog/blog-1.jpg',
    $image_base . '/blog/blog-2.jpg',
    $image_base . '/blog/blog-3.jpg',
	$image_base . '/blog/blog-4.jpg',
	$image_base . '/blog/blog-5.jpg',
	$image_base . '/blog/blog-6.jpg',
	$image_base . '/blog/blog-7.jpg',
	$image_base . '/blog/blog-8.jpg',
	$image_base . '/blog/blog-9.jpg',
	$image_base . '/blog/blog-10.jpg',
];

$parent_post_id = null;
foreach($images as $name) {
$filename = basename($name);
$upload_file = wp_upload_bits($filename, null, file_get_contents($name));
if (!$upload_file['error']) {
	$wp_filetype = wp_check_filetype($filename, null );
	$attachment = array(
		'post_mime_type' => $wp_filetype['type'],
		'post_parent' => $parent_post_id,
		'post_title' => preg_replace('/\.[^.]+$/', '', $filename),
		'post_excerpt' => 'setto caption',
		'post_status' => 'inherit'
	);
	$ImageId[] = $attachment_id = wp_insert_attachment( $attachment, $upload_file['file'], $parent_post_id );
	
	if (!is_wp_error($attachment_id)) {
		require_once(ABSPATH . "wp-admin" . '/includes/image.php');
		$attachment_data = wp_generate_attachment_metadata( $attachment_id, $upload_file['file'] );
		wp_update_attachment_metadata( $attachment_id,  $attachment_data );
	}
}

}

 update_option( 'ella_media_id', $ImageId );

