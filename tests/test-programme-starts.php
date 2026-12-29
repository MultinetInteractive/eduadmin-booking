<?php

class ProgrammeStartsTest extends WP_UnitTestCase {
	private function render_start( $max, $left, $use_form ) {
		update_option( 'eduadmin-useBookingFormFromApi', $use_form ? 'on' : 'off' );

		// Prime the price formatter's cache without contacting EduAdmin.
		EDU()->get_transient(
			'eduadmin-organization',
			static function () {
				return array( 'PriceIncVat' => false );
			},
			DAY_IN_SECONDS
		);

		$programme = array(
			'ProgrammeId'     => 7,
			'ProgrammeName'   => 'Example',
			'ProgrammeStarts' => array(
				array(
					'ProgrammeStartId'      => 42,
					'StartDate'             => '2030-03-01T09:00:00',
					'City'                  => 'Stockholm',
					'Events'                => array(),
					'MaxParticipantNumber'  => $max,
					'ParticipantNumberLeft' => $left,
					'ParticipantVat'        => 25,
					'PriceNames'            => array( array( 'Price' => 100 ) ),
					'BookingFormUrl'        => 'https://example.org/form/42',
				),
			),
		);

		ob_start();
		try {
			include EDUADMIN_PLUGIN_PATH . '/content/template/programme/template/detail-list.php';
			return ob_get_contents();
		} finally {
			ob_end_clean();
		}
	}

	public function test_full_start_has_no_booking_link() {
		foreach ( array( false, true ) as $use_form ) {
			foreach ( array( 0, '0', -1 ) as $left ) {
				$html = $this->render_start( 10, $left, $use_form );
				$this->assertStringContainsString( 'Stockholm', $html );
				$this->assertStringContainsString( 'class="fullBooked"', $html );
				$this->assertStringNotContainsString( 'submit-programme', $html );
			}
		}
	}

	public function test_available_and_unlimited_starts_keep_their_booking_links() {
		foreach ( array( false, true ) as $use_form ) {
			foreach ( array( array( 10, 1 ), array( 0, 0 ), array( '0', null ) ) as $capacity ) {
				$html = $this->render_start( $capacity[0], $capacity[1], $use_form );
				$this->assertStringNotContainsString( 'class="fullBooked"', $html );
				$this->assertStringContainsString( 'submit-programme', $html );
				$this->assertStringContainsString( $use_form ? 'edu_OpenEduBookingFormModal' : '/book/?id=42', $html );
			}
		}
	}
}
