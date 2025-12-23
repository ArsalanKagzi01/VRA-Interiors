<?php
add_theme_support( 'post-thumbnails' );
add_theme_support( 'automatic-feed-links' );
add_image_size( 'image-thumb', 310, 400, true );
add_image_size( 'portfolio-thumb', 370, 500, true );
add_image_size( 'header-image', 1500, 450, true );
add_image_size( 'header-image-mobile', 768, 400, true );
add_image_size( 'blog-thumb', 375, 220, true );
add_image_size( 'blog-featured-image-single', 850, 350, true );

add_action( 'wp_footer', 'ga_event_wp_footer' );
function ga_event_wp_footer() {
?>
<script type="text/javascript">
document.addEventListener( 'wpcf7mailsent', function( event ) {
    ga( 'send', 'event', 'Contact Form', 'submit' );
}, false );
</script>
<?php
}

// remove post type except from post
function wpc_remove_autop_for_posttype( $content )  
{	
	'post' !== get_post_type() && remove_filter( 'the_content', 'wpautop' );
    return $content;
}
add_filter( 'the_content', 'wpc_remove_autop_for_posttype', 0 );



add_action( 'after_setup_theme', 'head_cleanup' );
function head_cleanup(){
    // Add default posts and comments RSS feed links to head.
    add_theme_support( 'automatic-feed-links' );
    // disable comments feed
    add_filter( 'feed_links_show_comments_feed', '__return_false' ); 
}

/* DEFAULT 
************************************************************/

function my_admin_theme_style() {
    wp_enqueue_style('my-admin-theme', get_bloginfo('template_directory') . '/wp-admin.css');
}
add_action('admin_enqueue_scripts', 'my_admin_theme_style');
add_action('login_enqueue_scripts', 'my_admin_theme_style');

//* Enqueue scripts and styles
function parallax_enqueue_scripts_styles() {
	// Styles & Scripts
	//wp_enqueue_style( 'custom', get_stylesheet_directory_uri() . '/astyle.css', array() );

	if ( ! is_admin() ) {
        wp_dequeue_style( 'dashicons' );
    }
	
    // Unload ContactForm 7 from loading on every page
	add_filter( 'wpcf7_load_js', '__return_false' ); 
	add_filter( 'wpcf7_load_css', '__return_false' );
	wp_enqueue_script( 'custom', get_stylesheet_directory_uri() . '/includes/custom.js', array() );
}
add_action( 'wp_enqueue_scripts', 'parallax_enqueue_scripts_styles' );

add_filter( 'wpcf7_load_js', '__return_false' );
add_filter( 'wpcf7_load_css', '__return_false' );

function dashboard_footer () {
	//echo 'Powered by <a target="_blanc" href="http://clientexpander.com">Client Expander</a>';
}

add_filter('admin_footer_text', 'dashboard_footer');

function loginpage_custom_link() {
	return '/';
}
add_filter('login_headerurl','loginpage_custom_link');

// Customize the excerpt & more text
function custom_excerpt_length( $length ) {
	return 27;
}
add_filter( 'excerpt_length', 'custom_excerpt_length', 999 );
function new_excerpt_more( $more ) {
	return '...<p><a href="'. esc_url( get_permalink()) .'">Read More&nbsp; &#10148;</a></p>';
}
add_filter('excerpt_more', 'new_excerpt_more');

// Remove versions from scripts
function remove_cssjs_ver( $src ) {
    if( strpos( $src, '?ver=' ) )
        $src = remove_query_arg( 'ver', $src );
    return $src;
}
add_filter( 'style_loader_src', 'remove_cssjs_ver', 10, 2 );
add_filter( 'script_loader_src', 'remove_cssjs_ver', 10, 2 );

/* Anti Spam
************************************************************/
// for Comments
// Check if dummy field is set 
function preprocess_new_comment($commentdata) {
	if($_POST['dausernamehaha'] > "") {
		die('There was a problem submiting your message.');
	}
	return $commentdata;
}
add_action('preprocess_comment', 'preprocess_new_comment');

// add extra field to comment form
function change_comment_form_defaults( $default ) {
    $commenter = wp_get_current_commenter();	
    $default[ 'fields' ][ 'email' ] .= '<span class="dausername-span">' .
        '<label for="dausername">user2</label>
         <input id="dausername" name="dausername" size="30" type="text" /></span>';
    return $default;
}
add_filter( 'comment_form_defaults', 'change_comment_form_defaults');

/* Add Menu Support
************************************************************/

add_theme_support('menus');

register_nav_menus(
	array(
	'primary_navigation' => 'Primary Navigation',
	/*'mobile_navigation' => 'Mobile Navigation'*/
	)
);

/* Add Sidebar / Footer widget areas
************************************************************/

if ( function_exists('register_sidebar') ) {
	register_sidebar(array('name'=>'Footer 1',
	'id' => 'sidebar-1',
	'before_widget' => '<div class="footer-widget" id="%1$s">',
	'after_widget' => '</div>',
	'before_title' => '<h4 class="footer-widget-heading">',
	'after_title' => '</h4>'
	));
	register_sidebar(array('name'=>'Footer 3',
	'id' => 'sidebar-2',
	'before_widget' => '<div class="footer-widget" id="%1$s">',
	'after_widget' => '</div>',
	'before_title' => '<h4 class="footer-widget-heading">',
	'after_title' => '</h4>'
	));
	register_sidebar(array('name'=>'Footer 4',
	'id' => 'sidebar-4',
	'before_widget' => '<div class="footer-widget" id="%1$s">',
	'after_widget' => '</div>',
	'before_title' => '<h4 class="footer-widget-heading">',
	'after_title' => '</h4>'
	));
	register_sidebar(array('name'=>'Service Areas Footer',
	'id' => 'service-areas-footer',
	'before_widget' => '<div class="footer-widget" id="%1$s">',
	'after_widget' => '</div>',
	'before_title' => '',
	'after_title' => ''
	));
	register_sidebar(array('name'=>'Blog Sidebar',
	'id' => 'blog-sidebar',
	'before_widget' => '<div class="side-widget col-sm-6 col-md-12 col-xs-12" id="%1$s">',
	'after_widget' => '</div>',
	'before_title' => '<h4 class="side-widget-heading">',
	'after_title' => '</h4>'
	));
	
}

/* Hide Gallery from content
************************************************************/

function no_gallery($atts) {
    return "";
}

/* Get image meta
************************************************************/

function wp_get_attachment( $attachment_id ) {

    $attachment = get_post( $attachment_id );
    return array(
        'alt' => get_post_meta( $attachment->ID, '_wp_attachment_image_alt', true ),
        'caption' => $attachment->post_excerpt,
        'description' => $attachment->post_content,
        'href' => get_permalink( $attachment->ID ),
        'src' => $attachment->guid,
        'title' => $attachment->post_title
    );
}

/* Slider Gallery 
************************************************************/

add_filter('post_gallery', 'royal_slider_gallery', 10, 2);

function royal_slider_gallery($output, $attr) {

   global $post;
   $output2 = "";
   
   if (isset($attr['orderby'])) {
        $attr['orderby'] = sanitize_sql_orderby($attr['orderby']);
        if (!$attr['orderby'])
            unset($attr['orderby']);
    }

    extract(shortcode_atts(array(
        'order' => 'ASC',
        'orderby' => 'menu_order ID',
        'id' => $post->ID,
        'itemtag' => 'dl',
        'icontag' => 'dt',
        'captiontag' => 'dd',
        'columns' => 3,
        'size' => 'thumbnail',
        'include' => '',
        'exclude' => ''
    ), $attr));

    $id = intval($id);
    if ('RAND' == $order) $orderby = 'none';

    if (!empty($include)) {
        $include = preg_replace('/[^0-9,]+/', '', $include);
        $_attachments = get_posts(array('include' => $include, 'post_status' => 'inherit', 'post_type' => 'attachment', 'post_mime_type' => 'image', 'order' => $order, 'orderby' => $orderby));
	
        $attachments = array();
        foreach ($_attachments as $key => $val) {
            $attachments[$val->ID] = $_attachments[$key];
        }
    }

    if (empty($attachments)) return '';
		foreach ($attachments as $id => $attachment) {
			$img = wp_get_attachment_image_src($id,"full");
			$imgThumb = wp_get_attachment_image_src($id, array(125,125));
			$alt = $attachment->post_title;
			//$alt = get_post_meta( $attachment->ID ); // Get post meta by ID
			//$newalt = alt['_wp_attachment_image_alt']['0']; // Display Alt text
			$output .= ' <img width="'.$img[1].'" height="'.$img[2].'" data-rsTmb="' . $imgThumb[0] . '" class="" alt="' . $alt . '" src="' . $img[0] . '" /> ';	
			$output2 .= ' <img width="'.$img[1].'" height="'.$img[2].'" data-rsTmb="' . $imgThumb[0] . '" class="" alt="' . $alt . '" src="' . $img[0] . '" /> ';	
		}
	$output ='<div class="header-slider"><div class="royalSlider rsDefault">' . $output ;
   	$output = $output . '</div></div>';
	$output = $output . '<div class="rsNav2"></div>';

	$output = $output . '<div class="mobile-gallery" style="display:none;">'.$output2.'</div>';

   	return $output;
}

/* Custom Shortcodes
************************************************************/

add_shortcode( 'newline', 'newline_shortcode');
add_shortcode( 'font', 'font_shortcode');
add_shortcode( 'p', 'paragraph_shortcode');
add_shortcode( 'space', 'space_shortcode');
add_shortcode( 'layout', 'layout_shortcode');

add_shortcode( 'full-width-green', 'FullwidthGreen');
add_shortcode( 'full-width-grey', 'FullwidthGrey');
add_shortcode( 'half', 'half_div');
add_shortcode( 'third', 'third_div');
add_shortcode( 'tab', 'tab_shortcode');
add_shortcode( 'tabcontent', 'tabcontent_shortcode');
add_shortcode( 'button', 'button_style');
add_shortcode( 'heading', 'Heading_Style');

add_shortcode( 'service_areas', 'service_areas_shortcode');


add_filter('the_content', 'do_the_shortcodes', 10); // needed for nested shortcodes
function do_the_shortcodes($content) {
	$content = do_shortcode($content);
	$content = do_shortcode($content); 
	return $content; 
};

// BR Shortcode
function newline_shortcode( $atts,$content = null ){
	$ret = "<br>";
	return $ret;
};

// Paragraph Shortcode
function paragraph_shortcode( $atts,$content = null ){
	extract( shortcode_atts( array(
    	'margin'  => '25px',
		'class'  => ''
    ), $atts ) );
	if ($class !='') $class='class="' . $class . '"' ;
	$ret = "<p ".$class." style='margin-bottom:" .$margin. "'>". $content ."</p>";
	return $ret;
};


// Space Shortcode
function space_shortcode( $atts,$content = null ){
	extract( shortcode_atts( array(
    	'margin'  => '50px',
		'class' => ''
    ), $atts ) );
	$ret = "<div class='space-shortcode " .$class. "' style='overflow:hidden;clear:both; margin-bottom:" .$margin. "'></div>";
	return $ret;
}; 

// Tab Shortcode
function tab_shortcode( $atts,$content = null ){
	extract( shortcode_atts( array(
    	'cols'  => 4,
		'class' => '',
		'device' => 'md',
		'for' => 'add-id-here'
    ), $atts ) );
	$ret = '<div id="' . $for. '" onclick=toggleTab(this,"'. $for .'-content") class="ce-tabs col-'. $device .'-'. $cols .' '. $class .'">'. $content .'</div>';
	return $ret;
}; 

// Tabcontent Shortcode
function tabcontent_shortcode( $atts,$content = null ){
	extract( shortcode_atts( array(
		'class' => '',
		'name' => 'add-id-here'
    ), $atts ) );
	$ret = "<div style='display:none;' id='". $name ."-content' class='ce-tab-content ". $class ."'>". $content ."</div>";
	return $ret;
}; 

// Layout Shortcode
function layout_shortcode( $atts,$content = null ){
	extract( shortcode_atts( array(
    	'cols'  => 12,
		'class' => '',
		'device' => 'md',
    ), $atts ) );
	$ret = "<div class='col-". $device ."-". $cols ." ". $class ."'>". $content ."</div>";
	return $ret;
};

// Fort Shortcode
function font_shortcode( $atts,$content = null ){
	extract( shortcode_atts( array(
    	'size'  => '',
		'color' => '',
		'class' => '',
		'padtop' => 0,
		'padbot' => 0
    ), $atts ) );
	
	if (strlen($size) > 1) $size = " font-size:" . $size .";";
	if (strlen($color) > 1) $color = " color:" . $color.";";
	if (strlen($class) > 1) $class = " class='" . $class."'";
	if (strlen($padtop) > 1) $padtop = " padding-top:" . $padtop.";";
	if (strlen($padbot) > 1) $padbot = " padding-bottom:" . $padbot.";";
	
	$ret = "<div style='". $padtop . $padbot. $size . $color . "' ". $class .">". $content ."</div>";
	return $ret;
}; 

// Heading 
function Heading_Style( $atts,$content = null ){
	extract( shortcode_atts( array(
		'class' => '',
		'underline' => 'yes'
    ), $atts ) );
	
	$ret = "<div class='heading-style ". $class ."'>". $content ."</div>";
	$underline == "yes" ? $underline = "<div class='horizontal-line'> </div>" : $underline=""; 
	$ret .= $underline;
	return $ret;
};

// Button
function button_style( $atts,$content = null ){
	extract( shortcode_atts( array(
		'url' => ''
    ), $atts ) );
	$ret = "<div class='button-style'>". $content ."</div>";
	return $ret;
}; 

// 1/2 div (col-md-6)
function half_div( $atts,$content = null ){
	$ret = "<div class='col-md-6 half-row'>". $content ."</div>";
	return $ret;
};

// 1/3 div (col-md-4)
function third_div( $atts,$content = null ){
	$ret = "<div class='col-md-4 third-row'>". $content ."</div>";
	return $ret;
};

// Full Width Green
function FullwidthGreen( $atts,$content = null ){
	extract( shortcode_atts( array(
		'class' => '',
		'mystyle' => ''
    ), $atts ) );
	$ret = "</div> <div style='". $mystyle."'><div  style='". $mystyle ."' class='" . $class . " full-width-green container'>". $content ."</div></div><div class='container'>";
	return $ret;
}; 

// Full Width Grey
function FullwidthGrey( $atts,$content = null ){
	extract( shortcode_atts( array(
		'class' => ''
    ), $atts ) );
	$ret = "</div> <div style='background-color:#eeeeee;border-bottom:solid 1px #e0e0e0;'><div class='" . $class . " full-width-grey container'>". $content ."</div></div><div class='container'>";
	return $ret;
};

// Service Areas Shortcode
function service_areas_shortcode($atts,$content = null) {
	ob_start();
	get_template_part('service-areas');
	return ob_get_clean();
}

/* Post Type for Testimonials
************************************************************/

add_action( 'init', 'create_post_testimonials' );

function create_post_testimonials() {
	
	register_post_type( 'testimonials',
	array(
	  'labels' => array(
		'name' => __( 'Testimonials' ),
		'singular_name' => __( 'Testimonial' )
	  ),
	  'public' 		=> true,
	  'rewrite' 	=> true,
	  'has_archive' => false,
	  'menu_position' => 10,
	  'supports' 	=> array( 'title', 'editor','revisions','excerpt', 'thumbnail' ),
	  'menu_icon'	=> 'dashicons-format-quote',
	  'feeds' => false,
	  /*'rewrite' => array(
				'slug' => 'interior_design_galleries',
				'hierarchical' => true ,
		)*/
	)
	);
}

/* Add Extra fields for Testimonial Page
************************************************************/

add_action( 'admin_menu', 'create_testimonial_meta_box' );

function create_testimonial_meta_box() {
	add_meta_box( 'testimonial-meta-box2', 'Testimonial Details', 'testimonial_meta_box2', 'testimonials', 'normal', 'high' );
	add_meta_box( 'testimonial-meta-box', 'Testimonial for Bottom Slider', 'testimonial_meta_box', 'testimonials', 'normal', 'high' );
}
function testimonial_meta_box2( $object, $box ) { ?>
	<p>
    <label for="c2a_testimonial_title">Title</label></p>
    </p>
    <p>
    <input value="<?php echo ( get_post_meta( $object->ID, 'testimonial_title', true ) ); ?>" style="width:90%; box-shadow: inset 0 1px 11px rgba(0,0,0,.07);border: solid 1px #ddd; padding: 6px;" name="c2a_testimonial_title" id="c2a_testimonial_title" /></input>
    </p>
    <p>
    <label for="c2a_testimonial_shortdescription">Short Description</label></p>
    </p>
    <p>
    <textarea style="width:90%; box-shadow: inset 0 1px 11px rgba(0,0,0,.07);border: solid 1px #ddd; padding: 6px;" name="c2a_testimonial_shortdescription" id="c2a_testimonial_shortdescription" /><?php echo ( get_post_meta( $object->ID, 'testimonial_shortdescription', true ) ); ?></textarea>
    </p>
    <p>
    <label for="c2a_testimonial_author">Reviewer Name</label></p>
    </p>
    <p>
    <input value="<?php echo ( get_post_meta( $object->ID, 'testimonial_author', true ) ); ?>" style="width:90%; box-shadow: inset 0 1px 11px rgba(0,0,0,.07);border: solid 1px #ddd; padding: 6px;" name="c2a_testimonial_author" id="c2a_testimonial_author" /></input>
    </p>
    <p>
    <label for="c2a_testimonial_link">Link</label></p>
    </p>
    <p>
    <input value="<?php echo ( get_post_meta( $object->ID, 'testimonial_link', true ) ); ?>" style="width:90%; box-shadow: inset 0 1px 11px rgba(0,0,0,.07);border: solid 1px #ddd; padding: 6px;" name="c2a_testimonial_link" id="c2a_testimonial_link" /></input>
    </p> 
    <input type="hidden" name="my_meta_box_nonce2" value="<?php echo wp_create_nonce( plugin_basename( __FILE__ ) ); ?>" /> 
<?php }

function testimonial_meta_box( $object, $box ) { ?>
    <p>
    <label for="c2a_testimonial">Featured for Testimonial Slider</label></p>
    <p><?php
    $checked="";
    $meta = get_post_meta( $object->ID, 'featured_testimonial', true );
   
    if ($meta == "1") {
    	$checked= "checked";
    } 
    ?>
    <input <?php echo $checked; ?> name="c2a_featured_testimonial" id="c2a_featured_testimonial" type="checkbox" value="1">
    </p>
    <p>
    <label for="c2a_testimonial">Short description for Testimonial Slider</label></p>
    <p>
    <textarea style="width:90%; box-shadow: inset 0 1px 11px rgba(0,0,0,.07);border: solid 1px #ddd; padding: 6px;" name="c2a_testimonial" id="c2a_testimonial" /><?php echo ( get_post_meta( $object->ID, 'testimonial', true ) ); ?></textarea>
    </p>
    <input type="hidden" name="my_meta_box_nonce" value="<?php echo wp_create_nonce( plugin_basename( __FILE__ ) ); ?>" />
   
<?php }

add_action( 'save_post', 'my_save_testimonial_meta_box', 10, 2 );
add_action( 'save_post', 'my_save_testimonial_meta_box2', 10, 2 );

function my_save_testimonial_meta_box2( $post_id, $post ) {
	
	if ( !isset( $_POST['my_meta_box_nonce2']))
		return $post_id;
	if ( !wp_verify_nonce( $_POST['my_meta_box_nonce2'], plugin_basename( __FILE__ ) ) )
		return $post_id;
	if ( !current_user_can( 'edit_post', $post_id ) )
		return $post_id;
	// ------------------
	$meta_value1 = get_post_meta( $post_id, 'testimonial_title', true );	
	$new_meta_value1 = stripslashes( $_POST['c2a_testimonial_title'] );
	$meta_value2 = get_post_meta( $post_id, 'testimonial_shortdescription', true );	
	$new_meta_value2 = stripslashes( $_POST['c2a_testimonial_shortdescription'] );	
	$meta_value3 = get_post_meta( $post_id, 'testimonial_author', true );	
	$new_meta_value3 = stripslashes( $_POST['c2a_testimonial_author'] );
	$meta_value4 = get_post_meta( $post_id, 'testimonial_link', true );	
	$new_meta_value4 = stripslashes( $_POST['c2a_testimonial_link'] );	
	// ------------------
	if ( $new_meta_value1 != $meta_value1 ){
		update_post_meta( $post_id, 'testimonial_title', $new_meta_value1 );
	} elseif ( '' == $new_meta_value1 && $meta_value1 )
		delete_post_meta( $post_id, 'testimonial_title', $meta_value1 );
		
	if ( $new_meta_value2 != $meta_value2 ){
		update_post_meta( $post_id, 'testimonial_shortdescription', $new_meta_value2 );
	} elseif ( '' == $new_meta_value2 && $meta_value2 )
		delete_post_meta( $post_id, 'testimonial_shortdescription', $meta_value2 );
	
	if ( $new_meta_value3 != $meta_value3 ){
		update_post_meta( $post_id, 'testimonial_author', $new_meta_value3 );
	} elseif ( '' == $new_meta_value3 && $meta_value3 )
		delete_post_meta( $post_id, 'testimonial_author', $meta_value3 );
		
	if ( $new_meta_value4 != $meta_value4 ){
		update_post_meta( $post_id, 'testimonial_link', $new_meta_value4 );
	} elseif ( '' == $new_meta_value4 && $meta_value4 )
		delete_post_meta( $post_id, 'testimonial_link', $meta_value4 );
}

function my_save_testimonial_meta_box( $post_id, $post ) {
	
	if ( !isset( $_POST['my_meta_box_nonce']))
		return $post_id;
	if ( !wp_verify_nonce( $_POST['my_meta_box_nonce'], plugin_basename( __FILE__ ) ) )
		return $post_id;
	if ( !current_user_can( 'edit_post', $post_id ) )
		return $post_id;
	// ------------------
	$meta_value1 = get_post_meta( $post_id, 'testimonial', true );	
	$new_meta_value1 = stripslashes( $_POST['c2a_testimonial'] );
	$meta_value2 = get_post_meta( $post_id, 'featured_testimonial', true );
	$new_meta_value2 = stripslashes( $_POST['c2a_featured_testimonial'] );
	// ------------------
	if ( $new_meta_value1 != $meta_value1 ){
		update_post_meta( $post_id, 'testimonial', $new_meta_value1 );
	} elseif ( '' == $new_meta_value1 && $meta_value1 )
		delete_post_meta( $post_id, 'testimonial', $meta_value1 );
	
	if ( $new_meta_value2 != $meta_value2 ){
		update_post_meta( $post_id, 'featured_testimonial', $new_meta_value2 );
	} elseif ( '' == $new_meta_value2 && $meta_value2 )
		delete_post_meta( $post_id, 'featured_testimonial', $meta_value2 );
}

/* Pagination 
************************************************************/

function pagination($queryObject)
{  
	$range = 4;
	$showitems = ($range * 2)+1;  
	global $paged;
	if(empty($paged)) $paged = 1; 
	$pages = $queryObject->max_num_pages;
	if(!$pages)
	{
		$pages = 1;
	}
	if(1 != $pages)
	{
		echo "<div class='pagination hidden-sm'><span class='total-pages'>Page ".$paged." of ".$pages."</span>";
		if($paged > 2 && $paged > $range+1 && $showitems < $pages) echo "<a href='".get_pagenum_link(1)."'>&laquo;</a>";
		if($paged > 1 && $showitems < $pages) echo "<a href='".get_pagenum_link($paged - 1)."'>&lsaquo;</a>";
		for ($i=1; $i <= $pages; $i++)
	 		{
		 	if (1 != $pages &&( !($i >= $paged+$range+1 || $i <= $paged-$range-1) || $pages <= $showitems ))
		 	{
			echo ($paged == $i)? "<span class='current-page'>".$i."</span>":"<a href='".get_pagenum_link($i)."' class='page'>".$i."</a>";
			}
	 	}
	 if ($paged < $pages && $showitems < $pages) echo "<a href=\"".get_pagenum_link($paged + 1)."\">&rsaquo;</a>";  
	 if ($paged < $pages-1 &&  $paged+$range-1 < $pages && $showitems < $pages) echo "<a href='".get_pagenum_link($pages)."'>&raquo;</a>";
	 echo "</div>\n";
	}
}

/* Post Type for Photo Galleries
************************************************************/

add_action( 'init', 'create_post_photo_galleries' );

function create_post_photo_galleries() {
	
	register_post_type( 'photo-galleries',
	array(
	  'labels' => array(
		'name' => __( 'Photo Galleries' ),
		'singular_name' => __( 'Photo Gallery' )
	  ),
	  'public' 		=> true,
	  'rewrite' 	=> true,
	  'menu_position' => 10,
	  'supports' 	=> array( 'title', 'editor', 'thumbnail','revisions' ),
	  'menu_icon'	=> 'dashicons-format-image',
	  'taxonomies' => array('category'),
	  'feeds' => false,
	  'rewrite' => array(
			'slug' => 'portfolio',
			'hierarchical' => true ,
		),
	)
	);
}

/* Add Extra field for Call to Action
************************************************************/

add_action( 'admin_menu', 'create_call_to_action_meta_box' );

function create_call_to_action_meta_box() {
	add_meta_box( 'call-to-action-description-meta-box', 'Call to Action', 'call_to_action_description_meta_box', 'page', 'normal', 'high' );
}

function call_to_action_description_meta_box( $object, $box ) { ?>
		<p>
		<label for="c2a_description">Description: </label><br />
		<input value="<?php echo ( get_post_meta( $object->ID, 'Description', true ) ); ?>" style="width:90%; box-shadow: inset 0 1px 11px rgba(0,0,0,.07);border: solid 1px #ddd; padding: 6px;" name="c2a_description" id="c2a_description" /></input>
        </p><p>
        <label for="c2a_description">Link</label><br />
        <input style="width:50%;box-shadow: inset 0 1px 11px rgba(0,0,0,.07);border: solid 1px #ddd; padding: 6px;" name="c2a_link" id="c2a_link" value="<?php echo ( get_post_meta( $object->ID, 'Link', true ) ); ?>" ></input>
        </p><p>
        <label for="c2a_button_name">Button Text</label><br />
        <input style="width:150px;box-shadow: inset 0 1px 11px rgba(0,0,0,.07);border: solid 1px #ddd; padding: 6px;" name="c2a_button_name" id="c2a_button_name" value="<?php echo ( get_post_meta( $object->ID, 'Button_Name', true ) ); ?>" ></input>
		
        <input type="hidden" name="my_meta_box_nonce" value="<?php echo wp_create_nonce( plugin_basename( __FILE__ ) ); ?>" />
	</p>
    
<?php }
add_action( 'save_post', 'my_save_post_meta_box', 10, 2 );

function my_save_post_meta_box( $post_id, $post ) {
	if ( !isset( $_POST['my_meta_box_nonce']))
		return $post_id;
	if ( !wp_verify_nonce( $_POST['my_meta_box_nonce'], plugin_basename( __FILE__ ) ) )
		return $post_id;
	if ( !current_user_can( 'edit_post', $post_id ) )
		return $post_id;
	// ------------------
	$meta_value1 = get_post_meta( $post_id, 'Description', true );
	$new_meta_value1 = stripslashes( $_POST['c2a_description'] );
	
	$meta_value2 = get_post_meta( $post_id, 'Link', true );
	$new_meta_value2 = stripslashes( $_POST['c2a_link'] );
	
	$meta_value3 = get_post_meta( $post_id, 'Button_Name', true );
	$new_meta_value3 = stripslashes( $_POST['c2a_button_name'] );
	// ------------------
	if ( $new_meta_value1 != $meta_value1 )
		update_post_meta( $post_id, 'Description', $new_meta_value1 );

	elseif ( '' == $new_meta_value1 && $meta_value1 )
		delete_post_meta( $post_id, 'Description', $meta_value1 );
	// ------------------	
	if ( $new_meta_value2 != $meta_value2 )
		update_post_meta( $post_id, 'Link', $new_meta_value2 );

	elseif ( '' == $new_meta_value2 && $meta_value2 )
		delete_post_meta( $post_id, 'Link', $meta_value2 );
	// ------------------		
	if ( $new_meta_value3 != $meta_value3 )
		update_post_meta( $post_id, 'Button_Name', $new_meta_value3 );

	elseif ( '' == $new_meta_value3 && $meta_value3 )
		delete_post_meta( $post_id, 'Button_Name', $meta_value3 );
}

//setcookie(TEST_COOKIE, 'WP Cookie check', 0, COOKIEPATH, COOKIE_DOMAIN);
//if ( SITECOOKIEPATH != COOKIEPATH ) setcookie(TEST_COOKIE, 'WP Cookie check', 0, SITECOOKIEPATH, COOKIE_DOMAIN);

// Options Page
if( function_exists('acf_add_options_page') ) {
	
	acf_add_options_page(array(
		'page_title' 	=> 'Theme Options',
		'menu_title'	=> 'Theme Options',
		'menu_slug' 	=> 'theme-general-Options',
		'capability'	=> 'edit_posts',
		'redirect'		=> false
	));
}

// 1. Remove all the tabs
add_filter('woocommerce_product_tabs', '__return_empty_array');


// 2. Removing Product Meta from Single Product Page
remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40);


function add_title() {
    global $product;

    // Check if it's a single product page
    if (is_product()) {
        // Output the product title
        echo '<h1 class="product-title">' . get_the_title() . '</h1>';
    }
}

add_action('woocommerce_single_product_summary', 'add_title', 5);

?>