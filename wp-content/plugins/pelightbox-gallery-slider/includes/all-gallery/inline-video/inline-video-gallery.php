<?php 
/*
 * @link              https://pixelonetry.com
 * @since             1.5.6
 * @package           PeLightbox Gallery Slider WordPress Plugin       
 * @description       YouTube gallery output
 */

// Add image gallery script style
require_once( PELIGHTBOX_GALLERY_PATH. '/includes/all-gallery/inline-video/inline-video-gallery-style.php');

// Add YouTube gallery script and style
function pelightbox_gallery_custom_video_gallery($id) {

    // Get YouTube settings
    $cvideo_settings = get_post_meta($id, 'cvideo_settings', true);
    $customvideo_group = get_post_meta($id, 'customvideo_main', true);

    // Settings
    $cvideo_thumb_size = !empty($cvideo_settings[0]['cvideo_column_thumb_size']) ? $cvideo_settings[0]['cvideo_column_thumb_size'] : 'full';
    $pegall_you_order = !empty($cvideo_settings[0]['pegall_you_order']) ? $cvideo_settings[0]['pegall_you_order'] : 'asc';
    $cvideo_column_set = !empty($cvideo_settings[0]['cvideo_column']) ? $cvideo_settings[0]['cvideo_column'] : 1;

    // Reverse order if needed
    if ($pegall_you_order === 'desc') {
        $customvideo_group = array_reverse($customvideo_group);
    }

    // Set column class
    $column_class = 'columns-' . $cvideo_column_set;

    echo '<div class="pe-video-gallery-wrapper ' . esc_attr($column_class) . '">';

    // Loop through videos
    foreach ((array) $customvideo_group as $key => $customvideo_main) {
        $You_title = !empty($customvideo_main['you_title']) ? $customvideo_main['you_title'] : __('YouTube gallery','pelightbox-gallery-slider');
        $you_caption = !empty($customvideo_main['You_caption']) ? $customvideo_main['You_caption'] : $You_title;
     // $cvideo_image = isset($customvideo_main['cvideo_image_id']) ? wp_get_attachment_image_src($customvideo_main['cvideo_image_id'], $cvideo_thumb_size) : ''; // DISABLED FOR ONLY PRO VERSION

        $cvideo_url = isset($customvideo_main['cvideo_url']) ? $customvideo_main['cvideo_url'] : ''; 
        $cvideo_local = isset($customvideo_main['cvideo_local']) ? $customvideo_main['cvideo_local'] : ''; 
        $cvideo_id = ($cvideo_url) ? get_pegall_youtube_id($cvideo_url) : '';

        // Determine video URL
        $video_url = '';
        if (!empty($cvideo_url)) {
            $video_url = esc_url($cvideo_url);
        } elseif (!empty($cvideo_local)) {
            $video_url = esc_url($cvideo_local);
        }

        // Determine thumbnail
        $thumbnail = '';
        if ($cvideo_image) {
            $thumbnail = esc_url($cvideo_image[0]);
        } else {
            if ($cvideo_id) {
                $thumbnail = esc_url('//img.youtube.com/vi/'.$cvideo_id.'/hqdefault.jpg');
            } elseif ($cvideo_url && strpos($cvideo_url, 'vimeo.com') !== false) {
                $thumbnail = esc_url(get_pegall_vimeo_thumb($cvideo_url));
            } else {
                $thumbnail = esc_url(plugin_dir_url(__FILE__) . 'video-placeholder.jpg');
            }
        }
        ?>

        <div class="pe-video-link-wrapper">
            <a 
                href="<?php echo $video_url; ?>" 
                data-poster="<?php echo esc_url($thumbnail); ?>"
                class="peVideo"
                title="<?php echo esc_attr($You_title); ?>">
                <img src="<?php echo esc_url($thumbnail); ?>" alt="<?php echo esc_attr($You_title); ?>" />
            </a>
        </div>

        <?php
    }

    echo '</div>'; // Close wrapper
}
add_action('pelightbox_gallery_inline_gallery', 'pelightbox_gallery_custom_video_gallery');
