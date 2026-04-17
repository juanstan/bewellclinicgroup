<?php
if (!defined('ABSPATH')) exit;

function bewell_v2_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'));
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'bewell-parallax-v2'),
    ));
}
add_action('after_setup_theme', 'bewell_v2_setup');

function bewell_v2_assets() {
    wp_enqueue_style('bewell-v2-style', get_stylesheet_uri(), array(), '8.0.0');
    wp_enqueue_script('bewell-v2-script', get_template_directory_uri() . '/theme.js', array(), '8.0.0', true);
}
add_action('wp_enqueue_scripts', 'bewell_v2_assets');

function bewell_v2_customize($wp_customize) {
    $wp_customize->add_section('bewell_home', array(
        'title' => __('Homepage Content', 'bewell-parallax-v2'),
        'priority' => 30,
    ));

    $settings = array(
        'hero_eyebrow' => 'Advanced Aesthetic Medicine & Skincare',
        'hero_title' => "TIMELESS\nBEAUTY IN MEDICAL\nHANDS",
        'hero_text' => 'Exclusive treatments performed by expert physicians to rejuvenate, revitalise and enhance your natural beauty',
        'address' => "Calle Maestro Torralba 29,\nLa Zenia, Orihuela Costa, 03189",
        'phone' => '+34 623 72 39 77',
        'hours' => "Mon to Fri: 10am to 3pm\nSaturday & Sunday: Closed",
    );

    foreach ($settings as $key => $default) {
        $wp_customize->add_setting('bewell_' . $key, array(
            'default' => $default,
            'sanitize_callback' => 'sanitize_textarea_field',
        ));
        $wp_customize->add_control('bewell_' . $key, array(
            'label' => ucwords(str_replace('_', ' ', $key)),
            'section' => 'bewell_home',
            'type' => 'textarea',
        ));
    }
}
add_action('customize_register', 'bewell_v2_customize');

function bewell_v2_text($key, $fallback='') {
    return nl2br(esc_html(get_theme_mod('bewell_' . $key, $fallback)));
}

function bewell_team_cpt() {
    register_post_type('team_member', array(
        'labels' => array(
            'name' => __('Team Members', 'bewell-parallax-v2'),
            'singular_name' => __('Team Member', 'bewell-parallax-v2'),
            'add_new_item' => __('Add New Team Member', 'bewell-parallax-v2'),
            'edit_item' => __('Edit Team Member', 'bewell-parallax-v2'),
        ),
        'public' => true,
        'show_in_menu' => true,
        'show_in_rest' => true,
        'menu_icon' => 'dashicons-groups',
        'supports' => array('title','editor','thumbnail','page-attributes'),
        'has_archive' => false,
        'rewrite' => array('slug' => 'team-member'),
    ));
}
add_action('init','bewell_team_cpt');

function bewell_team_meta_box() {
    add_meta_box(
        'bewell_team_details',
        __('Team Member Details', 'bewell-parallax-v2'),
        'bewell_team_meta_box_html',
        'team_member',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'bewell_team_meta_box');

function bewell_team_meta_box_html($post) {
    wp_nonce_field('bewell_team_member_save', 'bewell_team_member_nonce');
    $role = get_post_meta($post->ID, '_bewell_team_role', true);
    $image_url = get_post_meta($post->ID, '_bewell_team_image_url', true);
    ?>
    <p>
        <label for="bewell_team_role"><strong><?php esc_html_e('Role / badge text', 'bewell-parallax-v2'); ?></strong></label>
        <input type="text" id="bewell_team_role" name="bewell_team_role" value="<?php echo esc_attr($role); ?>" style="width:100%;max-width:520px;margin-top:8px;" placeholder="<?php esc_attr_e('Example: General Practitioner', 'bewell-parallax-v2'); ?>">
    </p>
    <p>
        <label for="bewell_team_image_url"><strong><?php esc_html_e('Fallback image URL (optional)', 'bewell-parallax-v2'); ?></strong></label>
        <input type="url" id="bewell_team_image_url" name="bewell_team_image_url" value="<?php echo esc_attr($image_url); ?>" style="width:100%;max-width:520px;margin-top:8px;" placeholder="https://example.com/photo.jpg">
    </p>
    <p><?php esc_html_e('Use the main content box below for the short description that appears under the badge. Use Featured Image for the person photo. If no featured image is set, the fallback image URL will be used.', 'bewell-parallax-v2'); ?></p>
    <?php
}

function bewell_save_team_member_meta($post_id) {
    if (!isset($_POST['bewell_team_member_nonce']) || !wp_verify_nonce($_POST['bewell_team_member_nonce'], 'bewell_team_member_save')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    if (isset($_POST['bewell_team_role'])) {
        update_post_meta($post_id, '_bewell_team_role', sanitize_text_field(wp_unslash($_POST['bewell_team_role'])));
    }
    if (isset($_POST['bewell_team_image_url'])) {
        update_post_meta($post_id, '_bewell_team_image_url', esc_url_raw(wp_unslash($_POST['bewell_team_image_url'])));
    }
}
add_action('save_post_team_member', 'bewell_save_team_member_meta');

function bewell_get_team_members() {
    return new WP_Query(array(
        'post_type' => 'team_member',
        'posts_per_page' => -1,
        'orderby' => array(
            'menu_order' => 'ASC',
            'date' => 'ASC',
        ),
        'post_status' => 'publish',
    ));
}


function bewell_maybe_seed_team_members() {
    if (get_option('bewell_team_seeded_v1')) {
        return;
    }

    $existing = get_posts(array(
        'post_type' => 'team_member',
        'post_status' => array('publish', 'draft', 'pending', 'private'),
        'numberposts' => 1,
        'fields' => 'ids',
    ));

    if (!empty($existing)) {
        update_option('bewell_team_seeded_v1', 1);
        return;
    }

    bewell_import_demo_team_members();
    update_option('bewell_team_seeded_v1', 1);
}
add_action('after_switch_theme', 'bewell_maybe_seed_team_members');



function bewell_demo_team_members_data() {
    return array(
        array(
            'title' => 'Dra. Marieta Piqueras',
            'role' => 'General Practitioner',
            'description' => 'Specialises in Hair Restoration, Psychiatry & Aesthetic Medicine',
            'image_url' => 'https://static.wixstatic.com/media/9ab635_b43751f636f347acbe1fcd59f3dde9d7~mv2.jpg/v1/fill/w_980%2Ch_1470%2Cal_c%2Cq_85%2Cusm_0.66_1.00_0.01%2Cenc_avif%2Cquality_auto/Dr%20Marieta%20Piqueras.jpg',
        ),
        array(
            'title' => 'Daniel Fdez Dickmanns',
            'role' => 'Physiotherapist',
            'description' => 'Movement restored: guiding you to recovery',
            'image_url' => 'https://static.wixstatic.com/media/9ab635_5ca7bd6bc914491d9252d8575a125ef6~mv2.jpg/v1/fill/w_980%2Ch_1470%2Cal_c%2Cq_85%2Cusm_0.66_1.00_0.01%2Cenc_avif%2Cquality_auto/Daniel%20Dickmanns.jpg',
        ),
        array(
            'title' => 'Kellie Smith',
            'role' => 'Cosmetologist',
            'description' => 'Advanced Aesthetic Consultant & Skincare Professional',
            'image_url' => 'https://static.wixstatic.com/media/9ab635_243ee8e04a2c4e42ab74ae03251915e6~mv2.jpg/v1/fill/w_980%2Ch_1470%2Cal_c%2Cq_85%2Cusm_0.66_1.00_0.01%2Cenc_avif%2Cquality_auto/Kellie%20Smith.jpg',
        ),
    );
}

function bewell_import_demo_team_members() {
    $created = 0;
    foreach (bewell_demo_team_members_data() as $index => $member) {
        $existing = get_page_by_title($member['title'], OBJECT, 'team_member');
        if ($existing) {
            continue;
        }

        $post_id = wp_insert_post(array(
            'post_type' => 'team_member',
            'post_status' => 'publish',
            'post_title' => $member['title'],
            'post_content' => $member['description'],
            'menu_order' => $index,
        ));

        if (!is_wp_error($post_id) && $post_id) {
            update_post_meta($post_id, '_bewell_team_role', $member['role']);
            update_post_meta($post_id, '_bewell_team_image_url', esc_url_raw($member['image_url']));
            $created++;
        }
    }

    if ($created > 0) {
        update_option('bewell_team_seeded_v1', 1);
    }

    return $created;
}

function bewell_team_import_admin_menu() {
    add_menu_page(
        __('Import Demo Team', 'bewell-parallax-v2'),
        __('Import Demo Team', 'bewell-parallax-v2'),
        'manage_options',
        'bewell-import-demo-team',
        'bewell_team_import_admin_page',
        'dashicons-download',
        25
    );

    add_submenu_page(
        'bewell-import-demo-team',
        __('Import Demo Team', 'bewell-parallax-v2'),
        __('Open Importer', 'bewell-parallax-v2'),
        'manage_options',
        'bewell-import-demo-team',
        'bewell_team_import_admin_page'
    );
}
add_action('admin_menu', 'bewell_team_import_admin_menu');

function bewell_team_import_admin_notice() {
    global $pagenow, $typenow;

    if (!current_user_can('manage_options')) {
        return;
    }

    if ($pagenow === 'edit.php' && $typenow === 'team_member') {
        $url = admin_url('admin.php?page=bewell-import-demo-team');
        echo '<div class="notice notice-info"><p>';
        echo esc_html__('Need the original team members?', 'bewell-parallax-v2') . ' ';
        echo '<a class="button button-secondary" href="' . esc_url($url) . '">' . esc_html__('Open Import Demo Team', 'bewell-parallax-v2') . '</a>';
        echo '</p></div>';
    }
}
add_action('admin_notices', 'bewell_team_import_admin_notice');

function bewell_team_import_admin_page() {
    if (!current_user_can('manage_options')) {
        return;
    }

    $status = isset($_GET['imported']) ? sanitize_text_field(wp_unslash($_GET['imported'])) : '';
    ?>
    <div class="wrap">
        <h1><?php esc_html_e('Import Demo Team', 'bewell-parallax-v2'); ?></h1>
        <p><?php esc_html_e('Use this once to create the original team members as editable WordPress entries.', 'bewell-parallax-v2'); ?></p>
        <?php if ($status === 'success') : ?>
            <div class="notice notice-success is-dismissible"><p><?php esc_html_e('Demo team members were imported successfully.', 'bewell-parallax-v2'); ?></p></div>
        <?php elseif ($status === 'exists') : ?>
            <div class="notice notice-info is-dismissible"><p><?php esc_html_e('Those demo team members already exist, so no duplicates were created.', 'bewell-parallax-v2'); ?></p></div>
        <?php endif; ?>
        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <?php wp_nonce_field('bewell_import_demo_team_action', 'bewell_import_demo_team_nonce'); ?>
            <input type="hidden" name="action" value="bewell_import_demo_team">
            <?php submit_button(__('Import Marieta, Daniel and Kellie', 'bewell-parallax-v2')); ?>
        </form>
    </div>
    <?php
}

function bewell_handle_import_demo_team() {
    if (!current_user_can('manage_options')) {
        wp_die(esc_html__('You are not allowed to do this.', 'bewell-parallax-v2'));
    }

    check_admin_referer('bewell_import_demo_team_action', 'bewell_import_demo_team_nonce');

    $created = bewell_import_demo_team_members();
    $status = $created > 0 ? 'success' : 'exists';

    wp_safe_redirect(add_query_arg(array(
        'page' => 'bewell-import-demo-team',
        'imported' => $status,
    ), admin_url('admin.php')));
    exit;
}
add_action('admin_post_bewell_import_demo_team', 'bewell_handle_import_demo_team');


function bewell_treatment_cpt() {
    register_post_type('treatment', array(
        'labels' => array(
            'name' => __('Treatments', 'bewell-parallax-v2'),
            'singular_name' => __('Treatment', 'bewell-parallax-v2'),
            'add_new_item' => __('Add New Treatment', 'bewell-parallax-v2'),
            'edit_item' => __('Edit Treatment', 'bewell-parallax-v2'),
        ),
        'public' => true,
        'show_in_menu' => true,
        'show_in_rest' => true,
        'menu_icon' => 'dashicons-heart',
        'supports' => array('title','editor','thumbnail','excerpt','page-attributes'),
        'has_archive' => true,
        'rewrite' => array('slug' => 'treatments'),
    ));
}
add_action('init','bewell_treatment_cpt');

function bewell_treatment_meta_box() {
    add_meta_box(
        'bewell_treatment_details',
        __('Treatment Details', 'bewell-parallax-v2'),
        'bewell_treatment_meta_box_html',
        'treatment',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'bewell_treatment_meta_box');

function bewell_treatment_meta_box_html($post) {
    wp_nonce_field('bewell_treatment_save', 'bewell_treatment_nonce');
    $tagline = get_post_meta($post->ID, '_bewell_treatment_tagline', true);
    $button = get_post_meta($post->ID, '_bewell_treatment_button', true);
    $duration = get_post_meta($post->ID, '_bewell_treatment_duration', true);
    $price = get_post_meta($post->ID, '_bewell_treatment_price', true);
    $image_url = get_post_meta($post->ID, '_bewell_treatment_image_url', true);
    ?>
    <p>
        <label for="bewell_treatment_tagline"><strong><?php esc_html_e('Short label / category', 'bewell-parallax-v2'); ?></strong></label>
        <input type="text" id="bewell_treatment_tagline" name="bewell_treatment_tagline" value="<?php echo esc_attr($tagline); ?>" style="width:100%;max-width:520px;margin-top:8px;" placeholder="<?php esc_attr_e('Example: Aesthetics', 'bewell-parallax-v2'); ?>">
    </p>
    <p>
        <label for="bewell_treatment_duration"><strong><?php esc_html_e('Duration', 'bewell-parallax-v2'); ?></strong></label>
        <input type="text" id="bewell_treatment_duration" name="bewell_treatment_duration" value="<?php echo esc_attr($duration); ?>" style="width:100%;max-width:520px;margin-top:8px;" placeholder="<?php esc_attr_e('Example: 1 hr', 'bewell-parallax-v2'); ?>">
    </p>
    <p>
        <label for="bewell_treatment_price"><strong><?php esc_html_e('Price', 'bewell-parallax-v2'); ?></strong></label>
        <input type="text" id="bewell_treatment_price" name="bewell_treatment_price" value="<?php echo esc_attr($price); ?>" style="width:100%;max-width:520px;margin-top:8px;" placeholder="<?php esc_attr_e('Example: 50 €', 'bewell-parallax-v2'); ?>">
    </p>
    <p>
        <label for="bewell_treatment_button"><strong><?php esc_html_e('Button text', 'bewell-parallax-v2'); ?></strong></label>
        <input type="text" id="bewell_treatment_button" name="bewell_treatment_button" value="<?php echo esc_attr($button); ?>" style="width:100%;max-width:520px;margin-top:8px;" placeholder="<?php esc_attr_e('Example: Book consultation', 'bewell-parallax-v2'); ?>">
    </p>
    <p>
        <label for="bewell_treatment_image_url"><strong><?php esc_html_e('Fallback image URL (optional)', 'bewell-parallax-v2'); ?></strong></label>
        <input type="url" id="bewell_treatment_image_url" name="bewell_treatment_image_url" value="<?php echo esc_attr($image_url); ?>" style="width:100%;max-width:520px;margin-top:8px;" placeholder="https://example.com/treatment.jpg">
    </p>
    <p><?php esc_html_e('Use the main content box for the treatment description. Use Featured Image for the large image shown on the treatments page.', 'bewell-parallax-v2'); ?></p>
    <?php
}

function bewell_save_treatment_meta($post_id) {
    if (!isset($_POST['bewell_treatment_nonce']) || !wp_verify_nonce($_POST['bewell_treatment_nonce'], 'bewell_treatment_save')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    if (isset($_POST['bewell_treatment_tagline'])) {
        update_post_meta($post_id, '_bewell_treatment_tagline', sanitize_text_field(wp_unslash($_POST['bewell_treatment_tagline'])));
    }
    if (isset($_POST['bewell_treatment_button'])) {
        update_post_meta($post_id, '_bewell_treatment_button', sanitize_text_field(wp_unslash($_POST['bewell_treatment_button'])));
    }
    if (isset($_POST['bewell_treatment_duration'])) {
        update_post_meta($post_id, '_bewell_treatment_duration', sanitize_text_field(wp_unslash($_POST['bewell_treatment_duration'])));
    }
    if (isset($_POST['bewell_treatment_price'])) {
        update_post_meta($post_id, '_bewell_treatment_price', sanitize_text_field(wp_unslash($_POST['bewell_treatment_price'])));
    }
    if (isset($_POST['bewell_treatment_image_url'])) {
        update_post_meta($post_id, '_bewell_treatment_image_url', esc_url_raw(wp_unslash($_POST['bewell_treatment_image_url'])));
    }
}
add_action('save_post_treatment', 'bewell_save_treatment_meta');

function bewell_get_treatments($limit = -1) {
    return new WP_Query(array(
        'post_type' => 'treatment',
        'posts_per_page' => $limit,
        'orderby' => array(
            'menu_order' => 'ASC',
            'date' => 'ASC',
        ),
        'post_status' => 'publish',
    ));
}

function bewell_demo_treatments_data() {
    return array(
        array('title' => 'Power Peel', 'tagline' => 'Skin Rejuvenation', 'description' => 'A resurfacing facial treatment designed to refresh dull skin, improve texture and leave the complexion looking brighter and more refined.', 'image' => 'https://static.wixstatic.com/media/9ab635_0f1e7f8035ae4c098422ceb6788eb1f7~mv2.jpg/v1/fill/w_980%2Ch_1470%2Cal_c%2Cq_85%2Cusm_0.66_1.00_0.01%2Cenc_avif%2Cquality_auto/Treatments.jpg', 'duration' => '1 hr', 'price' => '50 €'),
        array('title' => 'Oxygen Purifying Facial', 'tagline' => 'Skin Rejuvenation', 'description' => 'A cleansing and oxygenating facial aimed at improving skin freshness, reducing congestion and supporting a healthy glow.', 'image' => 'https://static.wixstatic.com/media/9ab635_3cffb7bdda6643dfbb7f847877c10c69~mv2.jpg/v1/fill/w_980%2Ch_1150%2Cal_c%2Cq_85%2Cusm_0.66_1.00_0.01%2Cenc_avif%2Cquality_auto/Be%20Well%20Treatment.jpg', 'duration' => '1 hr', 'price' => '50 €'),
        array('title' => 'Terra Novo Facial', 'tagline' => 'Skin Rejuvenation', 'description' => 'A restorative facial treatment focused on hydration, skin comfort and a smoother, more radiant appearance.', 'image' => 'https://static.wixstatic.com/media/9ab635_0f1e7f8035ae4c098422ceb6788eb1f7~mv2.jpg/v1/fill/w_980%2Ch_1470%2Cal_c%2Cq_85%2Cusm_0.66_1.00_0.01%2Cenc_avif%2Cquality_auto/Treatments.jpg', 'duration' => '1 hr', 'price' => '50 €'),
        array('title' => 'Microneedling', 'tagline' => 'Skin Rejuvenation', 'description' => 'A collagen-stimulating treatment designed to support skin renewal, improve texture and enhance overall skin quality.', 'image' => 'https://static.wixstatic.com/media/9ab635_3cffb7bdda6643dfbb7f847877c10c69~mv2.jpg/v1/fill/w_980%2Ch_1150%2Cal_c%2Cq_85%2Cusm_0.66_1.00_0.01%2Cenc_avif%2Cquality_auto/Be%20Well%20Treatment.jpg', 'duration' => '1 hr', 'price' => '50 €'),
        array('title' => 'Injectables', 'tagline' => 'Aesthetics', 'description' => 'A personalised injectable treatment approach focused on balance, precision and natural-looking facial enhancement.', 'image' => 'https://static.wixstatic.com/media/9ab635_0f1e7f8035ae4c098422ceb6788eb1f7~mv2.jpg/v1/fill/w_980%2Ch_1470%2Cal_c%2Cq_85%2Cusm_0.66_1.00_0.01%2Cenc_avif%2Cquality_auto/Treatments.jpg', 'duration' => '1 hr', 'price' => '50 €'),
        array('title' => 'Body Contouring', 'tagline' => 'Aesthetics', 'description' => 'A treatment pathway aimed at refining shape and supporting body confidence with a tailored, non-surgical approach.', 'image' => 'https://static.wixstatic.com/media/11062b_3fb7f73ade6244bba960195bd61ed091~mv2.jpg/v1/fill/w_980%2Ch_1301%2Cal_c%2Cq_85%2Cusm_0.66_1.00_0.01%2Cenc_avif%2Cquality_auto/Man%20In%20White%20Shirt.jpg', 'duration' => '1 hr', 'price' => '50 €'),
        array('title' => 'Light Therapy', 'tagline' => 'Skin Rejuvenation', 'description' => 'A light-based treatment used to support skin clarity, calmness and a more even, revitalised complexion.', 'image' => 'https://static.wixstatic.com/media/9ab635_3cffb7bdda6643dfbb7f847877c10c69~mv2.jpg/v1/fill/w_980%2Ch_1150%2Cal_c%2Cq_85%2Cusm_0.66_1.00_0.01%2Cenc_avif%2Cquality_auto/Be%20Well%20Treatment.jpg', 'duration' => '1 hr', 'price' => '50 €'),
        array('title' => 'Active XT', 'tagline' => 'Skin Rejuvenation', 'description' => 'An advanced skincare treatment selected to target renewal, radiance and visible skin freshness.', 'image' => 'https://static.wixstatic.com/media/9ab635_0f1e7f8035ae4c098422ceb6788eb1f7~mv2.jpg/v1/fill/w_980%2Ch_1470%2Cal_c%2Cq_85%2Cusm_0.66_1.00_0.01%2Cenc_avif%2Cquality_auto/Treatments.jpg', 'duration' => '1 hr', 'price' => '50 €'),
        array('title' => 'Cryotherapy', 'tagline' => 'Wellness', 'description' => 'A wellness-focused treatment that uses cold exposure to support recovery, refreshment and overall wellbeing.', 'image' => 'https://static.wixstatic.com/media/11062b_3fb7f73ade6244bba960195bd61ed091~mv2.jpg/v1/fill/w_980%2Ch_1301%2Cal_c%2Cq_85%2Cusm_0.66_1.00_0.01%2Cenc_avif%2Cquality_auto/Man%20In%20White%20Shirt.jpg', 'duration' => '1 hr', 'price' => '50 €'),
        array('title' => 'Massage', 'tagline' => 'Wellness', 'description' => 'A tailored massage treatment designed to promote relaxation, ease tension and support a sense of physical wellbeing.', 'image' => 'https://static.wixstatic.com/media/9ab635_3cffb7bdda6643dfbb7f847877c10c69~mv2.jpg/v1/fill/w_980%2Ch_1150%2Cal_c%2Cq_85%2Cusm_0.66_1.00_0.01%2Cenc_avif%2Cquality_auto/Be%20Well%20Treatment.jpg', 'duration' => '1 hr', 'price' => '50 €'),
        array('title' => 'Phototherapy', 'tagline' => 'Skin Rejuvenation', 'description' => 'A treatment that uses targeted light support to improve skin appearance and contribute to a healthier-looking complexion.', 'image' => 'https://static.wixstatic.com/media/9ab635_0f1e7f8035ae4c098422ceb6788eb1f7~mv2.jpg/v1/fill/w_980%2Ch_1470%2Cal_c%2Cq_85%2Cusm_0.66_1.00_0.01%2Cenc_avif%2Cquality_auto/Treatments.jpg', 'duration' => '1 hr', 'price' => '50 €'),
        array('title' => 'Infrared Saunas', 'tagline' => 'Wellness', 'description' => 'A warming wellness treatment intended to encourage relaxation, comfort and a restorative self-care experience.', 'image' => 'https://static.wixstatic.com/media/11062b_3fb7f73ade6244bba960195bd61ed091~mv2.jpg/v1/fill/w_980%2Ch_1301%2Cal_c%2Cq_85%2Cusm_0.66_1.00_0.01%2Cenc_avif%2Cquality_auto/Man%20In%20White%20Shirt.jpg', 'duration' => '1 hr', 'price' => '50 €'),
    );
}

function bewell_maybe_seed_treatments() {
    if (get_option('bewell_treatments_seeded_v1')) {
        return;
    }

    $existing = get_posts(array(
        'post_type' => 'treatment',
        'post_status' => array('publish', 'draft', 'pending', 'private'),
        'numberposts' => 1,
        'fields' => 'ids',
    ));

    if (!empty($existing)) {
        update_option('bewell_treatments_seeded_v1', 1);
        return;
    }

    foreach (bewell_demo_treatments_data() as $index => $treatment) {
        $post_id = wp_insert_post(array(
            'post_type' => 'treatment',
            'post_status' => 'publish',
            'post_title' => $treatment['title'],
            'post_content' => $treatment['description'],
            'post_excerpt' => $treatment['description'],
            'menu_order' => $index,
        ));
        if (!is_wp_error($post_id) && $post_id) {
            update_post_meta($post_id, '_bewell_treatment_tagline', $treatment['tagline']);
            update_post_meta($post_id, '_bewell_treatment_button', 'Book Now');
            update_post_meta($post_id, '_bewell_treatment_duration', $treatment['duration']);
            update_post_meta($post_id, '_bewell_treatment_price', $treatment['price']);
            update_post_meta($post_id, '_bewell_treatment_image_url', esc_url_raw($treatment['image']));
        }
    }

    update_option('bewell_treatments_seeded_v1', 1);
}
add_action('after_switch_theme', 'bewell_maybe_seed_treatments');


function bewell_get_or_create_page($title, $slug, $content) {
    $existing = get_page_by_path($slug, OBJECT, 'page');
    if ($existing) {
        return $existing->ID;
    }

    $existing_by_title = get_page_by_title($title, OBJECT, 'page');
    if ($existing_by_title) {
        return $existing_by_title->ID;
    }

    return wp_insert_post(array(
        'post_type' => 'page',
        'post_status' => 'publish',
        'post_title' => $title,
        'post_name' => $slug,
        'post_content' => $content,
    ));
}

function bewell_seed_inner_pages_v9() {
    if (get_option('bewell_inner_pages_seeded_v9')) {
        return;
    }

    $treatments_url = get_post_type_archive_link('treatment');
    if (!$treatments_url) {
        $treatments_url = home_url('/treatments/');
    }

    $pages = array(
        array(
            'title' => 'About Us',
            'slug'  => 'about-us',
            'content' => '
<div class="inner-hero-card"><div class="eyebrow">About Be Well Clinic Group</div><h1>Care that feels personal, refined and professional.</h1><p>Be Well Clinic Group is built around thoughtful, patient-centred care. We combine medical knowledge, aesthetic judgement and a warm human approach so every patient feels listened to, respected and supported from the first consultation.</p></div>
<div class="page-section"><div class="panel-grid"><section class="panel"><div class="kicker">Our Approach</div><h2>Natural results, tailored to the individual</h2><p>We believe the best results are the ones that still look like you. Every treatment plan is designed around your goals, your features and your comfort, with a clear explanation of options, benefits and aftercare.</p><p>Whether you are looking for skin confidence, hair restoration support or a more complete wellbeing experience, our focus is always safety, balance and long-term trust.</p></section><section class="panel panel-dark"><div class="kicker">What Matters To Us</div><h2>Trust, detail and continuity of care</h2><ul><li>Personal consultations with clear guidance</li><li>Treatments delivered with professionalism and discretion</li><li>A calm clinic environment with an emphasis on comfort</li><li>Follow-up support so patients feel reassured after treatment</li></ul></section></div></div>
<div class="page-section"><div class="cta-strip"><div><strong>Explore our full treatment offering.</strong><p>Discover aesthetic, skincare and restorative treatment options tailored to individual needs.</p></div><a class="btn btn-primary" href="' . esc_url($treatments_url) . '">View Treatments</a></div></div>'
        ),
        array(
            'title' => 'Meet the Team',
            'slug'  => 'meet-the-team',
            'content' => '
<div class="inner-hero-card"><div class="eyebrow">Our Team</div><h1>The people behind Be Well Clinic Group.</h1><p>Our clinic brings together medical, aesthetic and wellbeing professionals who share the same goal: helping patients feel confident, cared for and informed at every step.</p></div>
<div class="page-section"><div class="panel-grid"><section class="panel"><div class="kicker">Clinical Philosophy</div><h2>Expert care with a personal touch</h2><p>We take time to understand each patient properly before recommending any treatment. That means honest advice, realistic outcomes and plans that are tailored rather than rushed.</p><p>Our team works collaboratively so patients benefit from a broader view of health, aesthetics and recovery.</p></section><section class="panel"><div class="kicker">Who We Help</div><h2>Support for a wide range of goals</h2><ul><li>Patients seeking a fresher, natural look</li><li>Clients wanting advanced skincare support</li><li>People exploring restorative hair treatments</li><li>Individuals looking for expert, trustworthy guidance</li></ul></section></div></div>
<div class="page-section"><div class="cta-strip"><div><strong>See the clinic team on the homepage.</strong><p>You can also manage and expand team profiles from WordPress admin using Team Members.</p></div><a class="btn btn-primary" href="' . esc_url(home_url('/#about')) . '">Go to Team Section</a></div></div>'
        ),
        array(
            'title' => 'Contact',
            'slug'  => 'contact',
            'content' => '
<div class="inner-hero-card"><div class="eyebrow">Contact Be Well Clinic Group</div><h1>We would be delighted to hear from you.</h1><p>If you would like to ask about a treatment, arrange a consultation or learn more about the clinic, please get in touch and we will respond as soon as possible.</p></div>
<div class="page-section"><div class="panel-grid"><section class="panel"><div class="kicker">Visit Or Message Us</div><h2>How to get in touch</h2><p><strong>Address</strong><br>Calle Maestro Torralba 29,<br>La Zenia, Orihuela Costa, 03189</p><p><strong>Phone / WhatsApp</strong><br>+34 623 72 39 77</p><p><strong>Opening Hours</strong><br>Monday to Friday: 10am to 3pm<br>Saturday &amp; Sunday: Closed</p></section><section class="panel panel-dark"><div class="kicker">Before You Contact Us</div><h2>Helpful information</h2><ul><li>Please mention the treatment you are interested in, if known</li><li>You are welcome to ask for a consultation before deciding</li><li>We can guide you on the most suitable next step based on your goals</li><li>Aftercare and suitability advice are always part of the process</li></ul></section></div></div>
<div class="page-section"><div class="cta-strip"><div><strong>Prefer using the homepage contact section?</strong><p>You can also use the contact area already built into the homepage design.</p></div><a class="btn btn-primary" href="' . esc_url(home_url('/#contact')) . '">Open Contact Section</a></div></div>'
        ),
        array(
            'title' => 'FAQ',
            'slug'  => 'faq',
            'content' => '
<div class="inner-hero-card"><div class="eyebrow">Frequently Asked Questions</div><h1>Answers to common questions before your visit.</h1><p>Every patient is different, but these are some of the questions people often ask before booking or attending a consultation.</p></div>
<div class="page-section faq-list">
<div class="faq-item"><h3>Do I need a consultation before treatment?</h3><p>Yes. A consultation helps us understand your goals, review suitability and recommend the most appropriate treatment plan for you.</p></div>
<div class="faq-item"><h3>Will my results look natural?</h3><p>That is always the aim. We focus on balanced, refined outcomes that enhance rather than overpower your natural features.</p></div>
<div class="faq-item"><h3>How do I know which treatment is right for me?</h3><p>You do not need to decide alone. During your consultation, the clinic can explain your options clearly and recommend the most suitable approach.</p></div>
<div class="faq-item"><h3>Is aftercare important?</h3><p>Yes. Good aftercare supports comfort, healing and the best possible outcome. You should always follow the guidance given after your appointment.</p></div>
<div class="faq-item"><h3>Can I ask questions before booking?</h3><p>Absolutely. The clinic welcomes enquiries and can help you understand the next step before you commit to any treatment.</p></div>
</div>'
        )
    );

    foreach ($pages as $page) {
        bewell_get_or_create_page($page['title'], $page['slug'], $page['content']);
    }

    update_option('bewell_inner_pages_seeded_v9', 1);
}
add_action('after_switch_theme', 'bewell_seed_inner_pages_v9');
