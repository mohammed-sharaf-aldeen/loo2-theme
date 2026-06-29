<?php
/**
 * Custom Slider Settings Page (Alternative to ACF)
 *
 * @package loo2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add admin menu for slider settings
 */
function loo2_slider_admin_menu() {
	add_theme_page(
		__( 'إعدادات السلايدر', 'loo2' ),
		__( 'السلايدر الرئيسي', 'loo2' ),
		'edit_theme_options',
		'loo2-slider-settings',
		'loo2_slider_settings_page'
	);
}
add_action( 'admin_menu', 'loo2_slider_admin_menu' );

/**
 * Register settings
 */
function loo2_slider_register_settings() {
	register_setting( 'loo2_slider_settings', 'loo2_hero_slides' );
	register_setting( 'loo2_slider_settings', 'loo2_featured_categories' );
	register_setting( 'loo2_slider_settings', 'loo2_side_banners' );
}
add_action( 'admin_init', 'loo2_slider_register_settings' );

/**
 * Enqueue admin scripts
 */
function loo2_slider_admin_scripts( $hook ) {
	if ( 'appearance_page_loo2-slider-settings' !== $hook ) {
		return;
	}

	wp_enqueue_media();
	wp_enqueue_script( 'jquery-ui-sortable' );
	
	wp_add_inline_script( 'jquery', "
		jQuery(document).ready(function($) {
			// Add slide
			$('#add-slide').on('click', function(e) {
				e.preventDefault();
				var slideIndex = $('.slide-item').length;
				var template = $('#slide-template').html().replace(/INDEX/g, slideIndex);
				$('#slides-container').append(template);
			});
			
			// Remove slide
			$(document).on('click', '.remove-slide', function(e) {
				e.preventDefault();
				$(this).closest('.slide-item').remove();
			});
			
			// Upload image
			$(document).on('click', '.upload-image-btn', function(e) {
				e.preventDefault();
				var button = $(this);
				var imageField = button.siblings('.slide-image');
				var imagePreview = button.siblings('.image-preview');
				
				var frame = wp.media({
					title: 'اختر صورة',
					button: { text: 'استخدم هذه الصورة' },
					multiple: false
				});
				
				frame.on('select', function() {
					var attachment = frame.state().get('selection').first().toJSON();
					imageField.val(attachment.url);
					imagePreview.html('<img src=\"' + attachment.url + '\" style=\"max-width: 200px; height: auto; margin-top: 10px;\">');
				});
				
				frame.open();
			});
			
			// Sortable slides
			$('#slides-container').sortable({
				handle: '.slide-handle',
				placeholder: 'slide-placeholder'
			});
		});
	" );
	
	wp_add_inline_style( 'wp-admin', "
		.slide-item {
			background: #fff;
			border: 1px solid #ccc;
			padding: 20px;
			margin-bottom: 15px;
			border-radius: 5px;
		}
		.slide-item h3 {
			margin: 0 0 15px 0;
			padding-bottom: 10px;
			border-bottom: 1px solid #eee;
			cursor: move;
		}
		.slide-placeholder {
			background: #f0f0f0;
			border: 2px dashed #ccc;
			height: 100px;
			margin-bottom: 15px;
		}
		.form-field {
			margin-bottom: 15px;
		}
		.form-field label {
			display: block;
			font-weight: bold;
			margin-bottom: 5px;
		}
		.form-field input[type='text'],
		.form-field input[type='url'] {
			width: 100%;
			max-width: 500px;
		}
		.remove-slide {
			color: #a00;
			text-decoration: none;
			float: left;
		}
		.remove-slide:hover {
			color: #dc3232;
		}
	" );
}
add_action( 'admin_enqueue_scripts', 'loo2_slider_admin_scripts' );

/**
 * Settings page HTML
 */
function loo2_slider_settings_page() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	// Save settings
	if ( isset( $_POST['loo2_slider_nonce'] ) && wp_verify_nonce( $_POST['loo2_slider_nonce'], 'loo2_slider_save' ) ) {
		if ( isset( $_POST['slides'] ) ) {
			update_option( 'loo2_hero_slides', array_values( $_POST['slides'] ) );
		}
		echo '<div class="notice notice-success"><p>' . esc_html__( 'تم حفظ الإعدادات بنجاح!', 'loo2' ) . '</p></div>';
	}

	$slides = get_option( 'loo2_hero_slides', array() );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'إعدادات السلايدر الرئيسي', 'loo2' ); ?></h1>
		
		<form method="post" action="">
			<?php wp_nonce_field( 'loo2_slider_save', 'loo2_slider_nonce' ); ?>
			
			<div id="slides-container">
				<?php
				if ( ! empty( $slides ) ) {
					foreach ( $slides as $index => $slide ) {
						loo2_render_slide_item( $index, $slide );
					}
				}
				?>
			</div>
			
			<p>
				<button type="button" id="add-slide" class="button button-secondary">
					<?php esc_html_e( '+ إضافة شريحة جديدة', 'loo2' ); ?>
				</button>
			</p>
			
			<p class="submit">
				<input type="submit" name="submit" class="button button-primary" value="<?php esc_attr_e( 'حفظ التغييرات', 'loo2' ); ?>">
			</p>
		</form>
		
		<!-- Slide Template -->
		<script type="text/html" id="slide-template">
			<?php loo2_render_slide_item( 'INDEX', array() ); ?>
		</script>
	</div>
	<?php
}

/**
 * Render single slide item
 */
function loo2_render_slide_item( $index, $slide = array() ) {
	$slide = wp_parse_args(
		$slide,
		array(
			'image'       => '',
			'title'       => '',
			'subtitle'    => '',
			'badge'       => 'متوفر الآن',
			'button_text' => 'اشتري الآن',
			'button_url'  => '',
		)
	);
	?>
	<div class="slide-item">
		<h3 class="slide-handle">
			<?php printf( esc_html__( 'شريحة #%s', 'loo2' ), '<span class="slide-number">' . ( is_numeric( $index ) ? $index + 1 : '1' ) . '</span>' ); ?>
			<a href="#" class="remove-slide"><?php esc_html_e( 'حذف', 'loo2' ); ?></a>
		</h3>
		
		<div class="form-field">
			<label><?php esc_html_e( 'صورة الخلفية', 'loo2' ); ?></label>
			<input type="hidden" name="slides[<?php echo esc_attr( $index ); ?>][image]" class="slide-image" value="<?php echo esc_url( $slide['image'] ); ?>">
			<button type="button" class="button upload-image-btn"><?php esc_html_e( 'اختر صورة', 'loo2' ); ?></button>
			<div class="image-preview">
				<?php if ( ! empty( $slide['image'] ) ) : ?>
					<img src="<?php echo esc_url( $slide['image'] ); ?>" style="max-width: 200px; height: auto; margin-top: 10px;">
				<?php endif; ?>
			</div>
		</div>
		
		<div class="form-field">
			<label><?php esc_html_e( 'العنوان', 'loo2' ); ?></label>
			<input type="text" name="slides[<?php echo esc_attr( $index ); ?>][title]" value="<?php echo esc_attr( $slide['title'] ); ?>" placeholder="OCTOPATH TRAVELER II">
		</div>
		
		<div class="form-field">
			<label><?php esc_html_e( 'العنوان الفرعي', 'loo2' ); ?></label>
			<input type="text" name="slides[<?php echo esc_attr( $index ); ?>][subtitle]" value="<?php echo esc_attr( $slide['subtitle'] ); ?>">
		</div>
		
		<div class="form-field">
			<label><?php esc_html_e( 'الشارة', 'loo2' ); ?></label>
			<input type="text" name="slides[<?php echo esc_attr( $index ); ?>][badge]" value="<?php echo esc_attr( $slide['badge'] ); ?>" placeholder="متوفر الآن">
		</div>
		
		<div class="form-field">
			<label><?php esc_html_e( 'نص الزر', 'loo2' ); ?></label>
			<input type="text" name="slides[<?php echo esc_attr( $index ); ?>][button_text]" value="<?php echo esc_attr( $slide['button_text'] ); ?>" placeholder="اشتري الآن">
		</div>
		
		<div class="form-field">
			<label><?php esc_html_e( 'رابط الزر', 'loo2' ); ?></label>
			<input type="url" name="slides[<?php echo esc_attr( $index ); ?>][button_url]" value="<?php echo esc_url( $slide['button_url'] ); ?>" placeholder="https://example.com">
		</div>
	</div>
	<?php
}

/**
 * Get hero slides (compatible with both ACF and custom settings)
 */
function loo2_get_hero_slides() {
	// Try ACF first
	if ( function_exists( 'get_field' ) ) {
		$slides = get_field( 'hero_slides' );
		if ( ! empty( $slides ) ) {
			return $slides;
		}
	}
	
	// Fallback to custom settings
	$slides = get_option( 'loo2_hero_slides', array() );
	
	// Convert to ACF-compatible format
	if ( ! empty( $slides ) ) {
		foreach ( $slides as &$slide ) {
			if ( ! empty( $slide['image'] ) && ! is_array( $slide['image'] ) ) {
				$slide['image'] = array( 'url' => $slide['image'] );
			}
		}
	}
	
	return $slides;
}
