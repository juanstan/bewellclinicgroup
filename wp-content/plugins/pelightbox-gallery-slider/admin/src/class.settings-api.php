<?php
/**
 * weDevs Settings API wrapper class
 *
 * @version 1.2 (18-Oct-2015)
 *
 * @author Tareq Hasan
 * @link http://tareq.weDevs.com Tareq's Planet
 * @example src/settings-api.php How to use the class
 */

if ( ! class_exists( 'npelightbox_gallery_settings' ) ) :

	class npelightbox_gallery_settings {

		protected $settings_sections = array();
		protected $settings_fields   = array();

		public function __construct() {
			// Enqueue admin assets (color-picker + our admin script/css)
			add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );
		}

		/**
		 * Enqueue scripts and styles for admin pages where settings appear.
		 *
		 * Note: If you want to restrict loading only to your plugin settings page,
		 * check $hook and return early when not matching.
		 */
		public function enqueue_admin_assets( $hook ) {
			// WP color picker & media
			wp_enqueue_style( 'wp-color-picker' );
			wp_enqueue_media();

			// jQuery is a WP core dependency; ensure it's present
			wp_enqueue_script( 'jquery' );

			// Enqueue our admin JS (handles colorpicker init, tabs, media uploader, etc.)
			wp_enqueue_script(
				'npelightbox-wsa-admin',
				plugin_dir_url( __FILE__ ) . 'wsa-admin.js',
				array( 'jquery', 'wp-color-picker' ),
				'1.0.0',
				true
			);

			// Enqueue admin CSS
			wp_enqueue_style(
				'npelightbox-wsa-admin-css',
				plugin_dir_url( __FILE__ ) . 'wsa-admin.css',
				array(),
				'1.0.0'
			);

			// If you need localized data in JS, add it here:
			wp_localize_script( 'npelightbox-wsa-admin', 'NPelWsaData', array(
				// example: 'ajax_url' => admin_url( 'admin-ajax.php' ),
			) );
		}

		/* Sections / Fields management */

		public function set_sections( $sections ) {
			$this->settings_sections = $sections;
			return $this;
		}

		public function add_section( $section ) {
			$this->settings_sections[] = $section;
			return $this;
		}

		public function set_fields( $fields ) {
			$this->settings_fields = $fields;
			return $this;
		}

		public function add_field( $section, $field ) {
			$defaults = array(
				'name'  => '',
				'label' => '',
				'desc'  => '',
				'type'  => 'text',
			);

			$arg                       = wp_parse_args( $field, $defaults );
			$this->settings_fields[ $section ][] = $arg;

			return $this;
		}

		/* Register sections & fields with WP Settings API */
		public function admin_init() {
			foreach ( $this->settings_sections as $section ) {
				if ( false === get_option( $section['id'] ) ) {
					add_option( $section['id'] );
				}

				$callback = isset( $section['callback'] ) ? $section['callback'] : null;

				if ( isset( $section['desc'] ) && ! empty( $section['desc'] ) ) {
					$callback = function () use ( $section ) {
						echo '<div class="inside">' . esc_html( $section['desc'] ) . '</div>';
					};
				}

				add_settings_section( $section['id'], esc_html( $section['title'] ), $callback, $section['id'] );
			}

			foreach ( $this->settings_fields as $section => $field ) {
				foreach ( $field as $option ) {
					$type = isset( $option['type'] ) ? $option['type'] : 'text';

					$args = array(
						'id'                => $option['name'],
						'label_for'         => "{$section}[{$option['name']}]",
						'desc'              => isset( $option['desc'] ) ? $option['desc'] : '',
						'name'              => $option['label'],
						'section'           => $section,
						'size'              => isset( $option['size'] ) ? $option['size'] : null,
						'options'           => isset( $option['options'] ) ? $option['options'] : '',
						'std'               => isset( $option['default'] ) ? $option['default'] : '',
						'sanitize_callback' => isset( $option['sanitize_callback'] ) ? $option['sanitize_callback'] : '',
						'type'              => $type,
					);

					add_settings_field(
						$section . '[' . $option['name'] . ']',
						esc_html( $option['label'] ),
						array( $this, 'callback_' . $type ),
						$section,
						$section,
						$args
					);
				}
			}

			foreach ( $this->settings_sections as $section ) {
				register_setting( $section['id'], $section['id'], array( $this, 'sanitize_options' ) );
			}
		}

		/* Helpers and callbacks */

		public function get_field_description( $args ) {
			if ( ! empty( $args['desc'] ) ) {
				return sprintf( '<p class="description">%s</p>', esc_html( $args['desc'] ) );
			}
			return '';
		}

		public function callback_text( $args ) {
			$value = esc_attr( $this->get_option( $args['id'], $args['section'], $args['std'] ) );
			$size  = isset( $args['size'] ) && ! is_null( $args['size'] ) ? $args['size'] : 'regular';
			$type  = isset( $args['type'] ) ? $args['type'] : 'text';

			$html  = sprintf(
				'<input type="%1$s" class="%2$s-text" id="%3$s[%4$s]" name="%3$s[%4$s]" value="%5$s" />',
				$type,
				$size,
				esc_attr( $args['section'] ),
				esc_attr( $args['id'] ),
				$value
			);
			$html .= $this->get_field_description( $args );

			echo wp_kses_post( $html );
		}

		public function callback_url( $args ) { $this->callback_text( $args ); }
		public function callback_number( $args ) { $this->callback_text( $args ); }

		public function callback_checkbox( $args ) {
			$value = esc_attr( $this->get_option( $args['id'], $args['section'], $args['std'] ) );

			$html  = '<fieldset>';
			$html .= sprintf( '<label for="wpuf-%1$s[%2$s]">', esc_attr( $args['section'] ), esc_attr( $args['id'] ) );
			$html .= sprintf( '<input type="hidden" name="%1$s[%2$s]" value="off" />', esc_attr( $args['section'] ), esc_attr( $args['id'] ) );
			$html .= sprintf(
				'<input type="checkbox" class="checkbox" id="wpuf-%1$s[%2$s]" name="%1$s[%2$s]" value="on" %3$s />',
				esc_attr( $args['section'] ),
				esc_attr( $args['id'] ),
				checked( $value, 'on', false )
			);
			$html .= sprintf( '%1$s</label>', esc_html( $args['desc'] ) );
			$html .= '</fieldset>';

			echo wp_kses_post( $html );
		}

		public function callback_multicheck( $args ) {
			$value = $this->get_option( $args['id'], $args['section'], $args['std'] );
			$html  = '<fieldset>';

			if ( is_array( $args['options'] ) ) {
				foreach ( $args['options'] as $key => $label ) {
					$checked = isset( $value[ $key ] ) ? $value[ $key ] : '0';
					$html   .= sprintf( '<label for="wpuf-%1$s[%2$s][%3$s]">', esc_attr( $args['section'] ), esc_attr( $args['id'] ), esc_attr( $key ) );
					$html   .= sprintf(
						'<input type="checkbox" class="checkbox" id="wpuf-%1$s[%2$s][%3$s]" name="%1$s[%2$s][%3$s]" value="%3$s" %4$s />',
						esc_attr( $args['section'] ),
						esc_attr( $args['id'] ),
						esc_attr( $key ),
						checked( $checked, $key, false )
					);
					$html   .= sprintf( '%1$s</label><br>', esc_html( $label ) );
				}
			}

			$html .= $this->get_field_description( $args );
			$html .= '</fieldset>';

			echo wp_kses_post( $html );
		}

		public function callback_select( $args ) {
			$value = esc_attr( $this->get_option( $args['id'], $args['section'], $args['std'] ) );
			$size  = isset( $args['size'] ) && ! is_null( $args['size'] ) ? $args['size'] : 'regular';
			$html  = sprintf( '<select class="%1$s" name="%2$s[%3$s]" id="%2$s[%3$s]">', $size, esc_attr( $args['section'] ), esc_attr( $args['id'] ) );

			if ( is_array( $args['options'] ) ) {
				foreach ( $args['options'] as $key => $label ) {
					$html .= sprintf( '<option value="%s"%s>%s</option>', esc_attr( $key ), selected( $value, $key, false ), esc_html( $label ) );
				}
			}

			$html .= sprintf( '</select>' );
			$html .= $this->get_field_description( $args );

			echo wp_kses_post( $html );
		}

		public function callback_textarea( $args ) {
			$value = esc_textarea( $this->get_option( $args['id'], $args['section'], $args['std'] ) );
			$size  = isset( $args['size'] ) && ! is_null( $args['size'] ) ? $args['size'] : 'regular';

			$html  = sprintf( '<textarea rows="5" cols="55" class="%1$s-text" id="%2$s[%3$s]" name="%2$s[%3$s]">%4$s</textarea>', $size, esc_attr( $args['section'] ), esc_attr( $args['id'] ), $value );
			$html .= $this->get_field_description( $args );

			echo wp_kses_post( $html );
		}

		public function sanitize_options( $options ) {
			foreach ( $options as $option_slug => $option_value ) {
				$sanitize_callback = $this->get_sanitize_callback( $option_slug );

				if ( $sanitize_callback ) {
					$options[ $option_slug ] = call_user_func( $sanitize_callback, $option_value );
					continue;
				}
			}

			return $options;
		}

		public function get_sanitize_callback( $slug = '' ) {
			if ( empty( $slug ) ) {
				return false;
			}

			foreach ( $this->settings_fields as $section => $options ) {
				foreach ( $options as $option ) {
					if ( $option['name'] !== $slug ) {
						continue;
					}

					return isset( $option['sanitize_callback'] ) && is_callable( $option['sanitize_callback'] ) ? $option['sanitize_callback'] : false;
				}
			}

			return false;
		}

		public function get_option( $option, $section, $default = '' ) {
			$options = get_option( $section );
			return isset( $options[ $option ] ) ? $options[ $option ] : $default;
		}

		public function show_navigation() {
			$html = '<h2 class="nav-tab-wrapper">';
			foreach ( $this->settings_sections as $tab ) {
				$html .= sprintf( '<a href="#%1$s" class="nav-tab" id="%1$s-tab">%2$s</a>', esc_attr( $tab['id'] ), esc_html( $tab['title'] ) );
			}
			$html .= '</h2>';

			echo wp_kses_post( $html );
		}

		public function show_forms() {
			?>
			<div class="metabox-holder">
				<?php foreach ( $this->settings_sections as $form ) : ?>
					<div id="<?php echo esc_attr( $form['id'] ); ?>" class="group" style="display: none;">
						<form method="post" action="options.php">
							<?php
							do_action( 'wsa_form_top_' . $form['id'], $form );
							settings_fields( $form['id'] );
							do_settings_sections( $form['id'] );
							do_action( 'wsa_form_bottom_' . $form['id'], $form );
							?>
							<div style="padding-left: 10px">
								<?php submit_button(); ?>
							</div>
						</form>
					</div>
				<?php endforeach; ?>
			</div>
			<?php
			// No inline script/style here — assets are enqueued in enqueue_admin_assets()
		}
	}

endif;

return new npelightbox_gallery_settings();
