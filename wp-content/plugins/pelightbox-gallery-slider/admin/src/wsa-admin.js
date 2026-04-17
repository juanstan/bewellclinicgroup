jQuery(document).ready(function($) {
    // Initialize WP color pickers
    $('.wp-color-picker-field').wpColorPicker();

    // Tabs logic
    $('.group').hide();
    var activetab = '';
    if (typeof(localStorage) !== 'undefined') {
        activetab = localStorage.getItem("activetab");
    }
    if (activetab !== '' && $(activetab).length) {
        $(activetab).fadeIn();
    } else {
        $('.group:first').fadeIn();
    }
    if (activetab !== '' && $(activetab + '-tab').length) {
        $(activetab + '-tab').addClass('nav-tab-active');
    } else {
        $('.nav-tab-wrapper a:first').addClass('nav-tab-active');
    }

    $('.nav-tab-wrapper a').on('click', function(evt) {
        $('.nav-tab-wrapper a').removeClass('nav-tab-active');
        $(this).addClass('nav-tab-active').blur();
        var clicked_group = $(this).attr('href');
        if (typeof(localStorage) !== 'undefined') {
            localStorage.setItem("activetab", $(this).attr('href'));
        }
        $('.group').hide();
        $(clicked_group).fadeIn();
        evt.preventDefault();
    });

    // Media uploader (for elements with .wpsa-browse)
    $('.wpsa-browse').on('click', function(event) {
        event.preventDefault();
        var self = $(this);

        var file_frame = wp.media.frames.file_frame = wp.media({
            title: self.data('uploader_title') || '',
            button: {
                text: self.data('uploader_button_text') || '',
            },
            multiple: false
        });

        file_frame.on('select', function() {
            var attachment = file_frame.state().get('selection').first().toJSON();
            self.prev('.wpsa-url').val(attachment.url);
        });

        file_frame.open();
    });
});
