<!--==============================
		Footer Area
==============================-->
<footer class="footer-wrapper footer-layout1">
	<div class="footer-top">
		<div class="container">
			<div class="row">
				<div class="col-sm footer-info_group">
					<div class="footer-info">
						<div class="media-body">
							<span class="footer-info_label text-uppercase">Office Address</span>
							<div class="footer-info_link">6910 E Chauncey Ln STE 220, Phoenix, AZ 85054</div>
						</div>
					</div>
				</div>
				<div class="col-sm footer-info_group">
					<div class="footer-info">
						<div class="media-body">
							<span class="footer-info_label text-uppercase">Office Hours</span>
							<div class="footer-info_link">Monday - Friday<br>9am - 5pm<br>Arizona Time</div>
						</div>
					</div>
				</div>
				<div class="col-sm footer-info_group">
					<div class="footer-info">
						<div class="media-body">
							<span class="footer-info_label text-uppercase">Contact Us</span>
							<div class="footer-info_link"><a href="mailto:contact@M2I.com">contact@invessio.com</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="widget-area">
		<div class="container">
			<div class="row justify-content-between">
				<div class="col-md-6 col-lg-4 col-xl-auto">
					<div class="widget footer-widget">
						<h3 class="widget_title"><?php echo get_field('mission_heading', 'option'); ?></h3>
						<div class="vs-widget-about">
							<p class="footer-text text-white"><?php echo get_field('mission_statement', 'option'); ?></p>

							<?php
							if (have_rows('social_media_links', 'option')) {
								echo '<div class="footer-social">';
								while (have_rows('social_media_links', 'option')) {
									the_row();
									echo '<a href="' . get_sub_field('social_link', 'option')['url'] . '"><i class="fab fa-' . get_sub_field('social_link', 'option')['title'] . '"></i></a>';
								}
								echo '</div>';
							}
							?>

						</div>
					</div>
				</div>
				<div class="col-md-6 col-lg-2 col-xl-auto">
					<div class="widget widget_nav_menu  footer-widget">
						<h3 class="widget_title text-uppercase">Resources</h3>
						<?php
						if (has_nav_menu('footer-menu')) {
							$locations = get_nav_menu_locations();
							$menu_id = $locations['footer-menu'];
							$menu_items = wp_get_nav_menu_items($menu_id);

							if ($menu_items) {
								echo '<div class="menu-all-pages-container"><ul class="menu">';
								foreach ($menu_items as $menu_item) {
									$title = $menu_item->title;
									$url = $menu_item->url;
									echo "<li><a href='" . esc_url($url) . "'>" . esc_html($title) . "</a></li>";
								}
								echo '</ul></div>';
							}
						}
						?>
					</div>
				</div>
				<div class="col-md-6 col-lg-2 col-xl-auto">
					<div class="widget widget_nav_menu  footer-widget">
						<h3 class="widget_title text-uppercase">Explore</h3>
						<?php
						if (has_nav_menu('footer-menu-2')) {
							$locations = get_nav_menu_locations();
							$menu_id = $locations['footer-menu-2'];
							$menu_items = wp_get_nav_menu_items($menu_id);

							if ($menu_items) {
								echo '<div class="menu-all-pages-container"><ul class="menu">';
								foreach ($menu_items as $menu_item) {
									$title = $menu_item->title;
									$url = $menu_item->url;
									echo "<li><a href='" . esc_url($url) . "'>" . esc_html($title) . "</a></li>";
								}
								echo '</ul></div>';
							}
						}
						?>
					</div>
				</div>
				<div class="col-md-6 col-lg-2 col-xl-auto">
					<div class="widget widget_nav_menu footer-widget d-flex flex-column justify-content-center align-items-center">
						<img width="200px" height="200px" src="https://m2i.com/wp-content/uploads/2024/11/21972-312_SOC_NonCPA_Blk.png" />
						<p class="text-white text-center mt-2 fw-bold" style="font-size: 12px;">SOC 2 Audited & Certified<br> for Secure Operations</p>
					</div>
				</div>
				<!-- 								<div class="col-md-6 col-lg-4 col-xl-auto">
										<div class="widget footer-widget">
												<h3 class="widget_title">Office Maps</h3>
												<div class="footer-map">
														<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3321.192920781972!2d-111.93379952351471!3d33.652162773310096!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x872b0865ea865053%3A0x773abc91cb59e7a!2sYrefy%2C%20LLC!5e0!3m2!1sen!2sus!4v1713478558027!5m2!1sen!2sus" width="400" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
												</div>
										</div>
								</div> -->

			</div>
		</div>
	</div>
	<div class="copyright-wrap">
		<div class="container">
			<p class="copyright-text">
				Copyright &copy; <?php echo wp_date('Y'); ?> <?php echo get_bloginfo('name', 'display'); ?>.
				<span class="fw-extrabold">INVESSIO</span>, LLC. All rights reserved.
			</p>
		</div>
	</div>
	<!--<div class="copyright-wrap py-2" style="background-color: #152B54;">
			<div class="container d-flex justify-content-start align-items-center text-left">
					<ul style="list-style: none;" class="mb-0 ps-0 d-flex">
						<li class="text-white"><span class="fw-bold">LEGAL:</span></li>
						<li class="px-2"><a class="text-white" href="https://m2i.com/m2i-disclaimer/">M2i Disclaimer</a></li>
					</ul>
			</div>
		</div>-->
</footer>


<!-- Scroll To Top -->
<a href="#" class="scrollToTop scroll-btn"><i class="far fa-arrow-up"></i></a>

</div><!-- /#wrapper -->

<script>
	// jQuery(document).ready(function($) {
	//     // Initialize tooltip
	//     $('[rel="tooltip"]').tooltip();

	//     // Function to rotate card
	//     window.rotateCard = function(btn) {
	//         var $card = $(btn).closest('.flip-card-container');
	//         console.log($card);
	//         if ($card.hasClass('hover')) {
	//             $card.removeClass('hover');
	//         } else {
	//             $card.addClass('hover');
	//         }
	//     };
	// });
</script>
<?php
wp_footer();
?>
</body>

</html>