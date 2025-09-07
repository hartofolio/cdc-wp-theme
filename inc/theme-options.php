<?php
/**
 * CMB2 Theme Options
 * @version 0.1.0 
 
 */
class Myprefix_Admin {
	/**
 	 * Option key, and option page slug
 	 * @var string
 	 */
	private $key = 'hart_options';
	/**
 	 * Options page metabox id
 	 * @var string
 	 */
	private $metabox_id = 'hart_option_metabox';
	/**
	 * Options Page title
	 * @var string
	 */
	protected $title = '';
	/**
	 * Options Page hook
	 * @var string
	 */
	protected $options_page = '';
	/**
	 * Holds an instance of the object
	 *
	 * @var Myprefix_Admin
	 **/
	private static $instance = null;
	/**
	 * Constructor
	 * @since 0.1.0
	 */
	private function __construct() {
		// Set our title
		$this->title = __( 'Theme Options', 'hart' );
	}
	/**
	 * Returns the running object
	 *
	 * @return Myprefix_Admin
	 **/
	public static function get_instance() {
		if( is_null( self::$instance ) ) {
			self::$instance = new self();
			self::$instance->hooks();
		}
		return self::$instance;
	}
	/**
	 * Initiate our hooks
	 * @since 0.1.0
	 */
	public function hooks() {
		add_action( 'admin_init', array( $this, 'init' ) );
		add_action( 'admin_menu', array( $this, 'add_options_page' ) );
		add_action( 'cmb2_admin_init', array( $this, 'add_options_page_metabox' ) );
	}
	/**
	 * Register our setting to WP
	 * @since  0.1.0
	 */
	public function init() {
		register_setting( $this->key, $this->key );
	}
	/**
	 * Add menu options page
	 * @since 0.1.0
	 */
	public function add_options_page() {
		$this->options_page = add_menu_page( $this->title, $this->title, 'manage_options', $this->key, array( $this, 'admin_page_display' ) );
		// Include CMB CSS in the head to avoid FOUC
		add_action( "admin_print_styles-{$this->options_page}", array( 'CMB2_hookup', 'enqueue_cmb_css' ) );
	}
	/**
	 * Admin page markup. Mostly handled by CMB2
	 * @since  0.1.0
	 */
	public function admin_page_display() {
		?>
		<div class="wrap cmb2-options-page <?php echo $this->key; ?>">
			<h2><?php echo esc_html( get_admin_page_title() ); ?></h2>
			<?php cmb2_metabox_form( $this->metabox_id, $this->key ); ?>
		</div>
		<?php
	}
	/**
	 * Add the options metabox to the array of metaboxes
	 * @since  0.1.0
	 */
	function add_options_page_metabox() {
		
		/* GET PAGES */
		$frontpage_id = (int)get_option( 'page_on_front' );
		
		$pages = get_pages();
		$listpage = array();
		foreach ( $pages as $page ){
			if($frontpage_id !== $page->ID){
				$listpage[$page->ID] = esc_html__( $page->post_title, 'cmb2' );		
			}
		}
		wp_reset_postdata();
		
		// hook in our save notices
		add_action( "cmb2_save_options-page_fields_{$this->metabox_id}", array( $this, 'settings_notices' ), 10, 2 );
		$cmb = new_cmb2_box( array(
			'id'         => $this->metabox_id,
			'hookup'     => false,
			'cmb_styles' => false,
			'show_on'    => array(
				// These are important, don't remove
				'key'   => 'options-page',
				'value' => array( $this->key, )
			),
		) );
		
		/*------------------------- 
			HEADER 
		-------------------------*/
		$csphone = $cmb->add_field( array(
			'id'          => 'to_csphone',
			'type'        => 'group',
			'description' => esc_html__( 'Add support', 'cmb2' ),
			'options'     => array(
				'group_title'   => esc_html__( 'Support {#}', 'cmb2' ), // {#} gets replaced by row number
				'add_button'    => esc_html__( 'Add Another Support', 'cmb2' ),
				'remove_button' => esc_html__( 'Remove Support', 'cmb2' ),
				'sortable'      => true, // beta
				'closed'     => true, // true to have the groups closed by default
			),
		) );
		$cmb->add_group_field( $csphone, array(
			'name' => esc_html__( 'Name', 'cmb2' ),
			'id'   => 'name',
			'type' => 'text',
		) );
		$cmb->add_group_field( $csphone, array(
			'name' => esc_html__( 'Phone', 'cmb2' ),
			'id'   => 'phone',
			'type' => 'text',
		) );
		
		$cmb->add_field( array(
			'name' => __( 'Email Addres', 'cmb2' ),
			'desc' => __( 'link for email icon', 'cmb2' ),
			'id'   => 'to_email',
			'type' => 'text',
		) );
		
		$cmb->add_field( array(
			'name'             => esc_html__( 'Why CDC Page', 'cmb2' ),
			'desc'             => __( 'Page for <strong>Why CDC</strong>', 'cmb2' ),
			'id'               => 'to_cdc',
			'type'             => 'select',
			'show_option_none' => true,
			'options'          => $listpage,
		) );
		
		$cmb->add_field( array(
			'name' 	=> esc_html__( 'Testimonial Background', 'cmb2' ),
			'desc'	=> __( 'Background image for Testimonial Section', 'cmb2' ),
			'id'   	=> 'to_testi_bg',
			'type' 	=> 'file',
		) );
		
		$cmb->add_field( array(
			'name'             => esc_html__( 'Contact Page', 'cmb2' ),
			'desc'             => __( 'Page that contain contact form', 'cmb2' ),
			'id'               => 'to_cpage',
			'type'             => 'select',
			'show_option_none' => true,
			'options'          => $listpage,
		) );
			
		$cmb->add_field( array(
			'name' => __( 'Map', 'cmb2' ),
			'desc' => __( 'iframe code for map to replace current map', 'cmb2' ),
			'id'   => 'to_map',
			'type' => 'textarea_code',
		) );
		
		$cmb->add_field( array(
			'name' => __( 'Footer Text', 'cmb2' ),
			'desc' => __( 'text to replace default footer text', 'cmb2' ),
			'id'   => 'to_footertext',
			'type' => 'textarea_code',
		) );
		
	}
	/**
	 * Register settings notices for display
	 *
	 * @since  0.1.0
	 * @param  int   $object_id Option key
	 * @param  array $updated   Array of updated fields
	 * @return void
	 */
	public function settings_notices( $object_id, $updated ) {
		if ( $object_id !== $this->key || empty( $updated ) ) {
			return;
		}
		add_settings_error( $this->key . '-notices', '', __( 'Settings updated.', 'hart' ), 'updated' );
		settings_errors( $this->key . '-notices' );
	}
	/**
	 * Public getter method for retrieving protected/private variables
	 * @since  0.1.0
	 * @param  string  $field Field to retrieve
	 * @return mixed          Field value or exception is thrown
	 */
	public function __get( $field ) {
		// Allowed fields to retrieve
		if ( in_array( $field, array( 'key', 'metabox_id', 'title', 'options_page' ), true ) ) {
			return $this->{$field};
		}
		throw new Exception( 'Invalid property: ' . $field );
	}
}
/**
 * Helper function to get/return the Myprefix_Admin object
 * @since  0.1.0
 * @return Myprefix_Admin object
 */
function myprefix_admin() {
	return Myprefix_Admin::get_instance();
}
/**
 * Wrapper function around cmb2_get_option
 * @since  0.1.0
 * @param  string  $key Options array key
 * @return mixed        Option value
 */
function myprefix_get_option( $key = '' ) {
	return cmb2_get_option( myprefix_admin()->key, $key );
}
// Get it started
myprefix_admin(); ?>