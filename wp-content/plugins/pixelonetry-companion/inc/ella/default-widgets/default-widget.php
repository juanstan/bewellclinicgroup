<?php
$activate = array(
     /* the default SIDEBAR ella-sidebar-primary */ 
        'sidebar-1' => array(
            'block-2',            // Gutenberg search block
            'text-2',             // Classic text widget
            'recent-posts-2',     // Classic recent posts
            'categories-2',       // Classic categories
            'archives-1',         // Classic archives
            'block-1'             // Gutenberg tag cloud block
        ),
     /* Footer widget */ 
		'ella-footer-widget-area' => array(
			 'text-1',
            'categories-1',
            'archives-1',
			'search-1',
        )
    );
    
    // Widget contents
    update_option('widget_block', array(
        1 => array('content' => '<!-- wp:tag-cloud /-->'),
        2 => array('content' => '<!-- wp:search {"label":"Search","buttonText":"Search"} /-->'),
    ));

    update_option('widget_text', array(
        1 => array(
            'title' => 'About Company',
            'text' => '<div class="contact-area">
                            <div class="contact-icon">
                                <div class="contact-corn"><i class="fa fa-phone"></i></div>
                            </div>
                            <div class="contact-info">
                                <p class="text"><a href="javascript:void(0);">70 975 975 70</a></p>
                            </div>
                        </div>
                        <div class="contact-area">
                            <div class="contact-icon">
                                <div class="contact-corn"><i class="fa fa-map-marker"></i></div>
                            </div>
                            <div class="contact-info">
                                <p class="text"><a href="javascript:void(0);">2130 Fulton Street San Diego, CA 94117 - 1080 USA</a></p>
                            </div>
                        </div>
                        <div class="contact-area">
                            <div class="contact-icon">
                                <div class="contact-corn"><i class="fa fa-envelope"></i></div>
                            </div>
                            <div class="contact-info">
                                <p class="text"><a href="javascript:void(0);">Info@example.com</a></p>
                            </div>
                        </div>
                        <div class="contact-area">
                            <div class="contact-icon">
                                <div class="contact-corn"><i class="fa fa-clock-o"></i></div>
                            </div>
                            <div class="contact-info">
                                <p class="text"><a href="javascript:void(0);">Office Hours 8:00AM - 6:00PM</a></p>
                            </div>
                        </div>'
        ),
        2 => array(
            'title' => 'TEXT WIDGET',
            'text' => 'Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Donec odio. Quisque volutpat mattis eros. Nullam malesuada erat ut turpis. Suspendisse urna nibh, viverra non, semper suscipit, posuere a, pede.',
            'filter' => false
        )
    ));

    update_option('widget_recent-posts', array(
        2 => array(
            'title' => 'RECENT POSTS',
            'number' => 5,
            'show_date' => true
        )
    ));

    update_option('widget_categories', array(
        1 => array('title' => 'Categories'),
        2 => array(
            'title' => 'CATEGORIES',
            'count' => 1,
            'hierarchical' => 0,
            'dropdown' => 0
        )
    ));

    update_option('widget_archives', array(
        1 => array('title' => 'Archives'),
        2 => array(
            'title' => 'Archives',
            'count' => 1,
            'dropdown' => 0
        )
    ));

    update_option('widget_search', array(
        1 => array('title' => 'Search'),
        2 => array('title' => 'Search')
    ));
		
    update_option('sidebars_widgets',  $activate);
	$MediaId = get_option('ella_media_id');
	set_theme_mod( 'custom_logo', $MediaId[0] );