<?php

/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package awareness
 */

?>

<footer id="colophon" class="site-footer">
	<div class="caution-border">&nbsp;</div>
	<div class="footer-logo">

	</div>

	<div class="footer-cards">
		<div class="card-corners">
			<h4>Get Around</h4>
			<ul>
				<li><a href="https://AwarenessIsKey.net/">Home</a></li>
				<li><a href="https://AwarenessIsKey.net/toolboxtalks/">Toolbox Talks</a></li>
				<li><a href="https://AwarenessIsKey.net/services/">Services</a></li>
				<li><a href="https://AwarenessIsKey.net/about/">About</a></li>
				<li><a href="https://AwarenessIsKey.net/contact/">Contact</a></li>
			</ul>
		</div>

		<div class="card-corners">
			<h4>Connect</h4>
			<div class="email">
				<a href="mailto:info@awarenessiskey.net">info@awarenessiskey.net</a>
			</div>
			<div class="social-icons">
				<a href="https://www.linkedin.com/company/awareness-is-key/" target="_blank"><img src="<?php echo get_template_directory_uri();  ?>/images/linkedinicon.png" alt="linkedin"></a>
			</div>
		</div>

		<div class="card-corners about">
			<h4>About</h4>
			<p>Our services assist our clients in Establishing, Growing and Improving their safety program. Awareness is Key’s client focus is Safety Process Development, Cultural Analysis and Regulatory Accountability.</p>
		</div>

	</div>
	<div class="site-info">
		<img src="<?php echo get_template_directory_uri(); ?>/images/rosielogo.png">

		<div class="date">
			&copy; Awareness Is Key 2025
		</div>
		<div class="site-by">
			<a href="https://www.carolmcmullin.com" target="_blank" rel="noopener"><img src="<?php echo get_template_directory_uri();  ?>/images/siteby-logo.svg" alt="site by Carol McMullin Digital Design"></a>
		</div>
	</div>

	<!-- .site-info -->
</footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>

</html>