<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wrap darkshield-modern">
	<div class="darkshield-page-head">
		<h1>🛡️ <?php esc_html_e( 'DarkShield — Settings', 'darkshield' ); ?></h1>
		<p><?php esc_html_e( 'Professional control panel for blocking, service allowlists, and Iranian CDN mirror routing.', 'darkshield' ); ?></p>
	</div>

	<?php require DARKSHIELD_PLUGIN_DIR . 'admin/views/partials/partial-nav-tabs.php'; ?>

	<div class="darkshield-panel">
		<form method="post" action="options.php">
			<?php
			settings_fields( 'darkshield_options' );
			do_settings_sections( 'darkshield-settings' );
			submit_button();
			?>
		</form>
	</div>
</div>
