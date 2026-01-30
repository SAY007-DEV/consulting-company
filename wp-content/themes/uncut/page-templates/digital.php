<?php
/*
 * Template Name: Digital Agency Other Pages
 * Description: A Page Template with a Page Builder design.
 */
$uncut_redux_demo = get_option('redux_demo');
    get_template_part('header/header', 'digital'); ?>
    <?php if (have_posts()){ ?>
	    <?php while (have_posts()) : the_post()?>
	        <?php the_content(); ?>
	    <?php endwhile; ?>
    <?php }else {
    echo esc_html__( 'Page Builder', 'uncut' );
    }?>
<?php
    get_template_part('footer/footer', 'digital');
?>