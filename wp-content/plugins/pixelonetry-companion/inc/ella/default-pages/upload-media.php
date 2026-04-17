<?php
$theme = wp_get_theme(); // gets the current theme
if( 'Spiral Creative Agency' == $theme->name){
	$file = get_template_directory_uri() .'/images/logo.png';
	$ImagePath = get_template_directory_uri() .'/images';
	//$file = PIXELONETRY_COMPANION_PLUGIN_URL .'inc/burgertech/images/logo.png';
	//$ImagePath = PIXELONETRY_COMPANION_PLUGIN_URL .'inc/burgertech/images';
}elseif( 'Spiral Lite One Page' == $theme->name){
	$file = get_template_directory_uri() .'/images/logo.png';
	$ImagePath = get_template_directory_uri() .'/images';
}elseif( 'Lora Lite One Page' == $theme->name){
	$file = get_stylesheet_directory_uri() . '/images/logo.png';
    $ImagePath = get_stylesheet_directory_uri() . '/images';
}elseif( 'Lusy Photography Portfolio' == $theme->name){
	$file = get_stylesheet_directory_uri() . '/assets/images/logo.png';
    $ImagePath = get_stylesheet_directory_uri() . '/assets/images';
}elseif( 'Ella Corporate' == $theme->name){
	$file = get_stylesheet_directory_uri() . '/img/header_logo_dark.png';
    $ImagePath = get_stylesheet_directory_uri() . '/img';
}else{
	$file = PIXELONETRY_COMPANION_PLUGIN_URL .'inc/ella/images/logo.png';
	$ImagePath = PIXELONETRY_COMPANION_PLUGIN_URL .'inc/ella/images';
}

$images = array(
	$ImagePath. '/logo.png',
);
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
			'post_excerpt' => 'ella caption',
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
