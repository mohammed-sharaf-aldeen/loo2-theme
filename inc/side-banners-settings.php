<?php
/**
 * Side Banners Settings Page
 *
 * @package loo2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add admin menu
 */
function loo2_side_banners_menu() {
	add_theme_page(
		__( 'البانرات الجانبية', 'loo2' ),
		__( 'البانرات الجانبية', 'loo2' ),
		'edit_theme_options',
		'loo2-side-banners',
		'loo2_side_banners_page'
	);
}
add_action( 'admin_menu', 'loo2_side_banners_menu' );

/**
 * Register settings
 */
function loo2_side_banners_register_settings() {
	register_setting( 'loo2_side_banners_settings', 'loo2_side_banners' );
}
add_action( 'admin_init', 'loo2_side_banners_register_settings' );

/**
 * Enqueue admin scripts
 */
function loo2_side_banners_admin_scripts( $hook ) {
	if ( 'appearance_page_loo2-side-banners' !== $hook ) {
		return;
	}

	wp_enqueue_media();
	
	wp_add_inline_script( 'jquery', "
		jQuery(document).ready(function($) {
			// Upload image
			$(document).on('click', '.upload-banner-image', function(e) {
				e.preventDefault();
				var button = $(this);
				var imageType = button.data('type'); // 'desktop' or 'mobile'
				var bannerIndex = button.data('banner');
				var imageField = $('#banner_' + bannerIndex + '_image_' + imageType);
				var imagePreview = $('#preview_' + bannerIndex + '_' + imageType);
				
				var frame = wp.media({
					title: imageType === 'desktop' ? 'اختر صورة للكمبيوتر' : 'اختر صورة للموبايل',
					button: { text: 'استخدم هذه الصورة' },
					multiple: false
				});
				
				frame.on('select', function() {
					var attachment = frame.state().get('selection').first().toJSON();
					imageField.val(attachment.url);
					imagePreview.html('<img src=\"' + attachment.url + '\" style=\"max-width: 200px; height: auto; margin-top: 10px; border-radius: 5px;\">');
				});
				
				frame.open();
			});
		});
	" );
	
	wp_add_inline_style( 'wp-admin', "
		.banner-item {
			background: #fff;
			border: 1px solid #ccc;
			padding: 20px;
			margin-bottom: 20px;
			border-radius: 5px;
		}
		.banner-item h3 {
			margin: 0 0 15px 0;
			padding-bottom: 10px;
			border-bottom: 1px solid #eee;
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
		.image-upload-group {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 20px;
			margin-top: 10px;
		}
		.image-upload-box {
			border: 1px solid #ddd;
			padding: 15px;
			border-radius: 5px;
			background: #f9f9f9;
		}
		.image-upload-box h4 {
			margin: 0 0 10px 0;
			font-size: 14px;
		}
	" );
}
add_action( 'admin_enqueue_scripts', 'loo2_side_banners_admin_scripts' );

/**
 * Settings page HTML
 */
function loo2_side_banners_page() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	// Save settings
	if ( isset( $_POST['loo2_banners_nonce'] ) && wp_verify_nonce( $_POST['loo2_banners_nonce'], 'loo2_banners_save' ) ) {
		if ( isset( $_POST['banners'] ) ) {
			update_option( 'loo2_side_banners', $_POST['banners'] );
		}
		echo '<div class="notice notice-success"><p>' . esc_html__( 'تم حفظ الإعدادات بنجاح!', 'loo2' ) . '</p></div>';
	}

	$saved_banners = get_option( 'loo2_side_banners', array() );
	
	// Default banners structure
	$default_banners = array(
		array( 'button_url' => '', 'image_desktop' => '', 'image_mobile' => '' ),
		array( 'button_url' => '', 'image_desktop' => '', 'image_mobile' => '' ),
		array( 'button_url' => '', 'image_desktop' => '', 'image_mobile' => '' ),
		array( 'button_url' => '', 'image_desktop' => '', 'image_mobile' => '' ),
		array( 'button_url' => '', 'image_desktop' => '', 'image_mobile' => '' ),
	);

	// Ensure we have 5 banners by merging saved with defaults
	$banners = array();
	for ( $i = 0; $i < 5; $i++ ) {
		if ( isset( $saved_banners[ $i ] ) ) {
			$banners[ $i ] = $saved_banners[ $i ];
		} else {
			$banners[ $i ] = $default_banners[ $i ] ?? array(
				'button_url'    => '',
				'image_desktop' => '',
				'image_mobile'  => '',
			);
		}
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'البانرات الجانبية للصفحة الرئيسية', 'loo2' ); ?></h1>
		<p><?php esc_html_e( 'يمكنك رفع صور مختلفة للكمبيوتر والموبايل لكل بانر', 'loo2' ); ?></p>
		
		<form method="post" action="">
			<?php wp_nonce_field( 'loo2_banners_save', 'loo2_banners_nonce' ); ?>
			
			<?php foreach ( $banners as $index => $banner ) : ?>
				<div class="banner-item">
					<h3><?php printf( esc_html__( 'بانر #%d', 'loo2' ), $index + 1 ); ?></h3>
					
					<div class="form-field">
						<label><?php esc_html_e( 'رابط البانر', 'loo2' ); ?></label>
						<input type="url" name="banners[<?php echo esc_attr( $index ); ?>][button_url]" value="<?php echo esc_url( $banner['button_url'] ?? '' ); ?>" placeholder="https://example.com">
					</div>
					
					<div class="form-field">
						<label><?php esc_html_e( 'الصور', 'loo2' ); ?></label>
						<div class="image-upload-group">
							<!-- Desktop Image -->
							<div class="image-upload-box">
								<h4>🖥️ <?php esc_html_e( 'صورة الكمبيوتر', 'loo2' ); ?></h4>
								<input type="hidden" id="banner_<?php echo esc_attr( $index ); ?>_image_desktop" name="banners[<?php echo esc_attr( $index ); ?>][image_desktop]" value="<?php echo esc_url( $banner['image_desktop'] ); ?>">
								<button type="button" class="button upload-banner-image" data-type="desktop" data-banner="<?php echo esc_attr( $index ); ?>">
									<?php esc_html_e( 'اختر صورة', 'loo2' ); ?>
								</button>
								<div id="preview_<?php echo esc_attr( $index ); ?>_desktop">
									<?php if ( ! empty( $banner['image_desktop'] ) ) : ?>
										<img src="<?php echo esc_url( $banner['image_desktop'] ); ?>" style="max-width: 200px; height: auto; margin-top: 10px; border-radius: 5px;">
									<?php endif; ?>
								</div>
							</div>
							
							<!-- Mobile Image -->
							<div class="image-upload-box">
								<h4>📱 <?php esc_html_e( 'صورة الموبايل', 'loo2' ); ?></h4>
								<input type="hidden" id="banner_<?php echo esc_attr( $index ); ?>_image_mobile" name="banners[<?php echo esc_attr( $index ); ?>][image_mobile]" value="<?php echo esc_url( $banner['image_mobile'] ); ?>">
								<button type="button" class="button upload-banner-image" data-type="mobile" data-banner="<?php echo esc_attr( $index ); ?>">
									<?php esc_html_e( 'اختر صورة', 'loo2' ); ?>
								</button>
								<div id="preview_<?php echo esc_attr( $index ); ?>_mobile">
									<?php if ( ! empty( $banner['image_mobile'] ) ) : ?>
										<img src="<?php echo esc_url( $banner['image_mobile'] ); ?>" style="max-width: 200px; height: auto; margin-top: 10px; border-radius: 5px;">
									<?php endif; ?>
								</div>
							</div>
						</div>
						<p class="description">
							<?php esc_html_e( '💡 نصيحة: استخدم صور بأبعاد مختلفة للكمبيوتر (أفقية) والموبايل (عمودية) للحصول على أفضل نتيجة', 'loo2' ); ?>
						</p>
					</div>
				</div>
			<?php endforeach; ?>
			
			<p class="submit">
				<input type="submit" name="submit" class="button button-primary" value="<?php esc_attr_e( 'حفظ التغييرات', 'loo2' ); ?>">
			</p>
		</form>
	</div>
	<?php
}

/**
 * Get side banners (compatible with both ACF and custom settings)
 */
function loo2_get_side_banners() {
	// Try ACF first
	if ( function_exists( 'get_field' ) ) {
		$banners = get_field( 'side_banners' );
		if ( ! empty( $banners ) ) {
			return $banners;
		}
	}
	
	// Fallback to custom settings
	$banners = get_option( 'loo2_side_banners', array() );
	
	// Default banners structure (used for fallback if DB is empty)
	$default_banners = array(
		array( 'button_url' => '', 'image_desktop' => '', 'image_mobile' => '' ),
		array( 'button_url' => '', 'image_desktop' => '', 'image_mobile' => '' ),
		array( 'button_url' => '', 'image_desktop' => '', 'image_mobile' => '' ),
		array( 'button_url' => '', 'image_desktop' => '', 'image_mobile' => '' ),
		array( 'button_url' => '', 'image_desktop' => '', 'image_mobile' => '' ),
	);

	// Ensure we have 5 banners by merging with defaults
	$merged_banners = array();
	for ( $i = 0; $i < 5; $i++ ) {
		if ( isset( $banners[ $i ] ) ) {
			$merged_banners[ $i ] = $banners[ $i ];
		} else {
			$merged_banners[ $i ] = $default_banners[ $i ] ?? array(
				'button_url'    => '',
				'image_desktop' => '',
				'image_mobile'  => '',
			);
		}
	}
	$banners = $merged_banners;
	
	// Convert to ACF-compatible format and ensure keys exist
	if ( ! empty( $banners ) ) {
		foreach ( $banners as &$banner ) {
			if ( ! empty( $banner['image_desktop'] ) && ! is_array( $banner['image_desktop'] ) ) {
				$banner['image'] = array( 'url' => $banner['image_desktop'] );
			}
			// Ensure title exists to prevent undefined index warnings
			if ( ! isset( $banner['title'] ) ) {
				$banner['title'] = '';
			}
			if ( ! isset( $banner['button_text'] ) ) {
				$banner['button_text'] = '';
			}
		}
	}
	
	return $banners;
}
