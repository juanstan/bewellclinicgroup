<?php
/*
$theme = wp_get_theme(); // gets the current theme
if( 'Lora Lite One Page' == $theme->name){
	$file = get_stylesheet_directory_uri() . '/images/logo.png';
    $ImagePath = get_stylesheet_directory_uri() . '/images';
}elseif( 'Lora Business One Page' == $theme->name){
	$file = get_stylesheet_directory_uri() . '/images/logo.png';
    $ImagePath = get_stylesheet_directory_uri() . '/images';
	
}else{
	$file = get_template_directory_uri() .'/images/logo.png';
	$ImagePath = get_template_directory_uri() .'/images';
}

$images = array(
$ImagePath. '/logo.png',
$ImagePath. '/blog/blog-1.jpg',
$ImagePath. '/blog/blog-2.jpg',
$ImagePath. '/blog/blog-3.jpg',
);
*/

$theme_name = $theme->name;

// Set logo path (child theme for specific themes, parent theme otherwise)
$logo_path = in_array($theme_name, ['Lora Lite One Page', 'Lora Business One Page'])
    ? get_stylesheet_directory_uri() . '/images/logo.png'
    : get_template_directory_uri() . '/images/logo.png';

// Always use parent theme for blog images
$blog_image_path = get_template_directory_uri() . '/images';

// Array of image paths
$images = [
    $logo_path,
    $blog_image_path . '/blog/blog-1.jpg',
    $blog_image_path . '/blog/blog-2.jpg',
    $blog_image_path . '/blog/blog-3.jpg',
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
