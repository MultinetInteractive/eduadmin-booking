<?php
// Shown on the booking page when the requested booking can't be shown: it doesn't
// exist any longer, or it wasn't made in this visitor's session.
?>
<div class="eduadmin">
	<div class="edu-modal warning">
		<?php echo esc_html_x( 'The booking could not be found.', 'frontend', 'eduadmin-booking' ); ?>
	</div>
</div>
