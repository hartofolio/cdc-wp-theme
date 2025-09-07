<?php 	
/*BACKEND LIBRARY*/

//01. TEXTDOMAIN : js_txtdomain --------------------------------------------------------
add_action('init', 'js_textdomain');
function js_textdomain() {
  load_plugin_textdomain('oy', false, 'oy');
}
//02. ICON PATH ------------------------------------------------------------------------
function iconpath($dir) {
  $themepath = get_bloginfo('template_directory');
  $iconpath = $themepath.'/images/'.$dir;
  return $iconpath;
}
//03. BACKEND MENU ---------------------------------------------------------------------
add_action('admin_menu', 'hf_backend_menu');
function hf_backend_menu() {
  //Top Menu
  if(function_exists('add_menu_page')){
    $hf_backnpage = add_menu_page(
        __('Scraper', 'oy'), //Page Title, textdomain
        __('Scraper', 'oy'), //Menu Label, textdomain
        'manage_options',  //Privilege
        'hf-backend',      //Slug
        'hf_backend_page', //Function Page
        //iconpath('ico.png'), // 16x16
        '3' // posisi    
    );
    add_action("admin_print_scripts-$hf_backnpage", 'hf_style');
  }
  //End Top Menu
  //Sub Menu
  if(function_exists('add_submenu_page')){
    
  }
  //End Sub Menu
}
//04. Register Setting
/*
add_action( 'admin_init', 'hf_regsettings' );
function hf_regsettings() {
	//--homepage--//
	register_setting( 'js-settings', 'fp_slide' );
	register_setting( 'js-settings', 'fp_title' );
	register_setting( 'js-settings', 'fp_tagline' );
	register_setting( 'js-settings', 'fp_link' );
	register_setting( 'js-settings', 'fp_hide' );
	register_setting( 'js-settings', 'fp_insta' );
	
	register_setting( 'js-settings', 'ftr_text' );
}
*/
/*JS BACKEND PAGE*/
function hf_backend_page(){
	require(TEMPLATEPATH.'/inc/simplehtmldom/simple_html_dom.php'); 
    $themeloc = get_template_directory_uri() . '/'; 
	if(isset($_POST['submit'])){
		$text = trim($_POST['url_text']);
		$textAr = explode("\n", $text);
		$textAr = array_filter($textAr, 'trim'); // remove any extra \r characters left behind
		$k=1;
		foreach ($textAr as $line) {
			$html = file_get_html($line);
			
			$title = $html->find('h1[class=top_title]');
			$title = $title->innertext;
			
			$image = $html->find('img[id=MainImgShow]');
			$image = $image->href;
			
			$my_post = array(
				'post_title'    => $title,
				'post_content'  => $image,
				'post_status'   => 'publish',
				'post_author'   => 1,
			);
			 
			// Insert the post into the database.
			wp_insert_post( $my_post );
		} 
	}
	?>
    <div class="wrap">
	<div id="icon-tools" class="icon32"><br/></div>
	<h2>Sunfrog to Posts</h2>
	<div class="inside">
		<form method="post">
			<p><label for="ftr_text">Footer Text</label><textarea id="url_text" class="url_text" name="url_text"></textarea></p>
			<p><input type="submit" name="submit" value="Submit" class="button-primary"/><!--pilihan lain : class="button-primary"--> </p>
		</form>
	</div>
    </div>
    <?php
}
/*HF Style*/
function hf_style(){
$themeloc = get_template_directory_uri() . '/images/';
?>
<style type="text/css">

</style>
<?php
}















?>
