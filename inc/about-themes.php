<?php
//about theme info
add_action( 'admin_menu', 'skt_yogi_lite_abouttheme' );
function skt_yogi_lite_abouttheme() {    	
	add_theme_page( esc_html__('About Theme', 'skt-yogi-lite'), esc_html__('About Theme', 'skt-yogi-lite'), 'edit_theme_options', 'skt_yogi_lite_guide', 'skt_yogi_lite_mostrar_guide');   
} 
//guidline for about theme
function skt_yogi_lite_mostrar_guide() { 
	//custom function about theme customizer
	$return = add_query_arg( array()) ;
?>
<div class="wrapper-info">
	<div class="col-left">
   		   <div class="col-left-area">
			  <?php esc_html_e('Theme Information', 'skt-yogi-lite'); ?>
		   </div>
          <p><?php esc_html_e('SKT Yogi Lite is a simple adapatable, flexible, easy to use multipurpose theme meant for yoga, fitness, meditation, stretching, exercise, asanas, poses, postures, pranayama, relaxation, mindfulness treatment, counseling, psychotherapy, rehabilitation, therapy, intervention, healing, remedy, care, therapeutic session, energy healing, spiritual healing, hands-on healing, Reiki therapy, Reiki treatment, energy therapy, alternative healing, Reiki practice, holistic healing, Reiki session. Fast loading, SEO optimized, WooCommerce friendly, Elementor based.','skt-yogi-lite'); ?></p>
          <a href="<?php echo esc_url(SKT_YOGI_LITE_SKTTHEMES_PRO_THEME_URL); ?>"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/images/free-vs-pro.png" alt="" /></a>
	</div><!-- .col-left -->
	<div class="col-right">			
			<div class="centerbold">
				<hr />
				<a href="<?php echo esc_url(SKT_YOGI_LITE_SKTTHEMES_LIVE_DEMO); ?>" target="_blank"><?php esc_html_e('Live Demo', 'skt-yogi-lite'); ?></a> | 
				<a href="<?php echo esc_url(SKT_YOGI_LITE_SKTTHEMES_PRO_THEME_URL); ?>"><?php esc_html_e('Buy Pro', 'skt-yogi-lite'); ?></a> | 
				<a href="<?php echo esc_url(SKT_YOGI_LITE_SKTTHEMES_THEME_DOC); ?>" target="_blank"><?php esc_html_e('Documentation', 'skt-yogi-lite'); ?></a>
                <div class="space5"></div>
				<hr />                
                <a href="<?php echo esc_url(SKT_YOGI_LITE_SKTTHEMES_THEMES); ?>" target="_blank"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/images/sktskill.jpg" alt="" /></a>
			</div>		
	</div><!-- .col-right -->
</div><!-- .wrapper-info -->
<?php } ?>