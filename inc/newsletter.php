<?php
/**
 * Newsletter Functionality
 *
 * Handles custom database table creation, admin interface, CSV export, and AJAX submission.
 *
 * @package loo2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Class Loo2_Newsletter
 */
class Loo2_Newsletter {

	/**
	 * Table name
	 *
	 * @var string
	 */
	private $table_name;

	/**
	 * Constructor
	 */
	public function __construct() {
		global $wpdb;
		$this->table_name = $wpdb->prefix . 'loo2_subscribers';

		// Create table on theme activation or init
		add_action( 'after_switch_theme', array( $this, 'create_table' ) );
		add_action( 'admin_init', array( $this, 'check_table_exists' ) );

		// Admin Menu
		add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );

		// Handle CSV Export
		add_action( 'admin_init', array( $this, 'handle_csv_export' ) );

		// AJAX Handlers
		add_action( 'wp_ajax_loo2_newsletter_subscribe', array( $this, 'handle_subscription' ) );
		add_action( 'wp_ajax_nopriv_loo2_newsletter_subscribe', array( $this, 'handle_subscription' ) );
	}

	/**
	 * Check if table exists, if not create it (useful if theme is already active)
	 */
	public function check_table_exists() {
		global $wpdb;
		if ( $wpdb->get_var( "SHOW TABLES LIKE '{$this->table_name}'" ) !== $this->table_name ) {
			$this->create_table();
		}
	}

	/**
	 * Create Custom Database Table
	 */
	public function create_table() {
		global $wpdb;
		$charset_collate = $wpdb->get_charset_collate();

		$sql = "CREATE TABLE {$this->table_name} (
			id bigint(20) NOT NULL AUTO_INCREMENT,
			email varchar(100) NOT NULL,
			created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
			PRIMARY KEY  (id),
			UNIQUE KEY email (email)
		) $charset_collate;";

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		dbDelta( $sql );
	}

	/**
	 * Add Admin Menu
	 */
	public function add_admin_menu() {
		add_menu_page(
			__( 'النشرة الإخبارية', 'loo2' ),
			__( 'النشرة الإخبارية', 'loo2' ),
			'manage_options',
			'loo2-newsletter',
			array( $this, 'admin_page_html' ),
			'dashicons-email-alt',
			30
		);
	}

	/**
	 * Admin Page HTML
	 */
	public function admin_page_html() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		global $wpdb;
		$subscribers = $wpdb->get_results( "SELECT * FROM {$this->table_name} ORDER BY created_at DESC" );
		?>
		<div class="wrap">
			<h1 class="wp-heading-inline"><?php esc_html_e( 'المشتركون في النشرة الإخبارية', 'loo2' ); ?></h1>
			
			<form method="post" action="" style="display:inline-block; margin-right: 15px;">
				<?php wp_nonce_field( 'loo2_export_newsletter', 'loo2_export_newsletter_nonce' ); ?>
				<button type="submit" name="loo2_export_csv" class="page-title-action">
					<?php esc_html_e( 'تصدير المشتركين (CSV)', 'loo2' ); ?>
				</button>
			</form>
			
			<hr class="wp-header-end">

			<table class="wp-list-table widefat fixed striped table-view-list">
				<thead>
					<tr>
						<th scope="col" class="manage-column column-primary"><?php esc_html_e( 'البريد الإلكتروني', 'loo2' ); ?></th>
						<th scope="col" class="manage-column"><?php esc_html_e( 'تاريخ الاشتراك', 'loo2' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php if ( $subscribers ) : ?>
						<?php foreach ( $subscribers as $sub ) : ?>
							<tr>
								<td class="column-primary" data-colname="<?php esc_attr_e( 'البريد الإلكتروني', 'loo2' ); ?>">
									<strong><?php echo esc_html( $sub->email ); ?></strong>
								</td>
								<td data-colname="<?php esc_attr_e( 'تاريخ الاشتراك', 'loo2' ); ?>">
									<?php echo esc_html( wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), strtotime( $sub->created_at ) ) ); ?>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php else : ?>
						<tr>
							<td colspan="2"><?php esc_html_e( 'لا يوجد مشتركون بعد.', 'loo2' ); ?></td>
						</tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
		<?php
	}

	/**
	 * Handle CSV Export
	 */
	public function handle_csv_export() {
		if ( ! isset( $_POST['loo2_export_csv'] ) ) {
			return;
		}

		if ( ! isset( $_POST['loo2_export_newsletter_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['loo2_export_newsletter_nonce'] ) ), 'loo2_export_newsletter' ) ) {
			wp_die( esc_html__( 'Security check failed.', 'loo2' ) );
		}

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to export data.', 'loo2' ) );
		}

		global $wpdb;
		$subscribers  = $wpdb->get_results( "SELECT email, created_at FROM {$this->table_name} ORDER BY created_at DESC", ARRAY_A );
		$filename = 'newsletter-subscribers-' . date( 'Y-m-d' ) . '.csv';

		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=' . $filename );

		$output = fopen( 'php://output', 'w' );
		
		// Add BOM to fix UTF-8 in Excel
		fputs( $output, $bom = chr(0xEF) . chr(0xBB) . chr(0xBF) );

		// CSV Headers
		fputcsv( $output, array( 'Email', 'Date Subscribed' ) );

		foreach ( $subscribers as $row ) {
			fputcsv( $output, $row );
		}

		fclose( $output );
		exit;
	}

	/**
	 * Handle AJAX Subscription
	 */
	public function handle_subscription() {
		// Verify nonce
		if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'loo2_newsletter' ) ) {
			wp_send_json_error( array( 'message' => __( 'Security check failed. Please refresh the page.', 'loo2' ) ) );
		}

		// Sanitize and validate email
		$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';

		if ( ! is_email( $email ) ) {
			wp_send_json_error( array( 'message' => __( 'الرجاء إدخال بريد إلكتروني صحيح.', 'loo2' ) ) );
		}

		global $wpdb;
		
		// Check if email already exists
		$exists = $wpdb->get_var( $wpdb->prepare( "SELECT id FROM {$this->table_name} WHERE email = %s", $email ) );

		if ( $exists ) {
			wp_send_json_error( array( 'message' => __( 'ايميلك موجود عندنا', 'loo2' ) ) );
		}

		// Insert new email
		$inserted = $wpdb->insert(
			$this->table_name,
			array(
				'email'      => $email,
				'created_at' => current_time( 'mysql' ),
			),
			array(
				'%s',
				'%s',
			)
		);

		if ( $inserted ) {
			wp_send_json_success( array( 'message' => __( 'تم اضافة الايميل بنجاح', 'loo2' ) ) );
		} else {
			wp_send_json_error( array( 'message' => __( 'حدث خطأ أثناء الاشتراك. يرجى المحاولة مرة أخرى.', 'loo2' ) ) );
		}
	}
}

// Initialize the class
new Loo2_Newsletter();
