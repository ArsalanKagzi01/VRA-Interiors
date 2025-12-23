<?php 
/*
Template Name: Landing Page Template
*/
?>

<?php get_header(); ?>

</head>
<body <?php body_class(); ?>> 

<?php include "includes/header/header-navigation.php" ?>

        <?php 
		global $currentPostID;
		
		while(have_posts()) : the_post(); 
			
			$currentPostID = get_the_ID();
		   	
			if (has_post_thumbnail()) {
			?>
            <div class="header-image">           
            	<div class="hidden-xs"><?php the_post_thumbnail('header-image'); ?></div>
                <div class="visible-xs"><?php the_post_thumbnail('header-image-mobile'); ?></div>
            </div>
            <?php } ?>

            <section>

			<div class="container main-content lp-template">
            	
            <?php
			
			the_content();
           	?>
            
            </div>

            </section>
			
        <?php endwhile; ?>

		<div class="green-footer-work lp-work">
        	<div class="container">
				<?php 
				set_query_var('pageid', get_the_ID() );
				get_template_part('recent-work'); ?>
            </div>
        </div>

		<div class="footer-reviews-wrap lp-reviews">
        <?php 
            $testimonial_title = get_post_meta($currentPostID, 'testimonial_title', true);
            $testimonial_description = get_post_meta($currentPostID, 'testimonial_description', true);

            if (!empty($testimonial_title) || !empty($testimonial_description)) :
        ?>
            <div class="lp-testimonial-section">
                <div class="container">
                    <h2><?php echo esc_html($testimonial_title); ?></h2>
                    <p><?php echo esc_html($testimonial_description); ?></p>
                </div>
            </div>
        <?php endif; ?>

        <?php get_template_part('reviews-slider'); ?>
    </div>

		
<?php get_footer(); ?>