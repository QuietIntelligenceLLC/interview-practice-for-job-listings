<?php
/**
 * The settings page.
 *
 * @package MockInterviewPractice
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the one option with its fields.
 */
function mipjl_register_settings() {
	register_setting(
		'mipjl',
		'mipjl_options',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'mipjl_clean_options',
		)
	);
	add_settings_section( 'mipjl_main', '', '__return_false', 'mipjl' );
	add_settings_field( 'mipjl_types', __( 'Show the button under', 'mock-interview-practice-by-interviewwhisperer' ), 'mipjl_field_types', 'mipjl', 'mipjl_main' );
	add_settings_field( 'mipjl_label', __( 'Words on the button', 'mock-interview-practice-by-interviewwhisperer' ), 'mipjl_field_label', 'mipjl', 'mipjl_main', array( 'label_for' => 'mipjl_label' ) );
	add_settings_field( 'mipjl_look', __( 'Look of the practice', 'mock-interview-practice-by-interviewwhisperer' ), 'mipjl_field_look', 'mipjl', 'mipjl_main' );
}

/**
 * Keep only what the form can hold.
 *
 * @param mixed $input What was sent.
 * @return array
 */
function mipjl_clean_options( $input ) {
	$input = is_array( $input ) ? $input : array();
	$types = isset( $input['types'] ) && is_array( $input['types'] ) ? array_map( 'sanitize_key', $input['types'] ) : array();
	$label = isset( $input['label'] ) ? mb_substr( sanitize_text_field( $input['label'] ), 0, 80 ) : '';
	return array(
		'types' => array_values( array_filter( $types, 'post_type_exists' ) ),
		'label' => '' !== $label ? $label : __( 'Practice the interview for this job', 'mock-interview-practice-by-interviewwhisperer' ),
		'look'  => isset( $input['look'] ) && 'dark' === $input['look'] ? 'dark' : 'light',
	);
}

/**
 * Add the page under Settings.
 */
function mipjl_add_settings_page() {
	add_options_page(
		__( 'Mock Interview Practice', 'mock-interview-practice-by-interviewwhisperer' ),
		__( 'Interview Practice', 'mock-interview-practice-by-interviewwhisperer' ),
		'manage_options',
		'mipjl',
		'mipjl_settings_page'
	);
}

/**
 * The link on the list of plugins.
 *
 * @param string[] $links The links.
 * @return string[]
 */
function mipjl_settings_link( $links ) {
	array_unshift( $links, sprintf( '<a href="%s">%s</a>', esc_url( admin_url( 'options-general.php?page=mipjl' ) ), esc_html__( 'Settings', 'mock-interview-practice-by-interviewwhisperer' ) ) );
	return $links;
}

/**
 * One checkbox for each public post type. The types of job plugins come first.
 */
function mipjl_field_types() {
	$chosen = mipjl_options()['types'];
	$types  = array_diff_key( get_post_types( array( 'public' => true ), 'objects' ), array( 'attachment' => 1 ) );
	$known  = array_intersect_key( $types, array_flip( mipjl_known_types() ) );
	echo '<fieldset>';
	foreach ( $known + $types as $type ) {
		printf(
			'<label style="display:block;margin-bottom:6px"><input type="checkbox" name="mipjl_options[types][]" value="%1$s" %2$s> %3$s <code>%1$s</code></label>',
			esc_attr( $type->name ),
			checked( in_array( $type->name, $chosen, true ), true, false ),
			esc_html( $type->labels->name )
		);
	}
	echo '</fieldset><p class="description">';
	if ( ! $known ) {
		esc_html_e( 'No job plugin found. Tick the type that holds your jobs, or put the block "Mock interview practice" on any page.', 'mock-interview-practice-by-interviewwhisperer' );
	} else {
		esc_html_e( 'The button stands at the end of each listing. On any other page, use the block "Mock interview practice" or the shortcode [mock_interview_practice].', 'mock-interview-practice-by-interviewwhisperer' );
	}
	echo '</p>';
}

/**
 * The words on the button.
 */
function mipjl_field_label() {
	printf( '<input type="text" class="regular-text" id="mipjl_label" name="mipjl_options[label]" maxlength="80" value="%s">', esc_attr( mipjl_options()['label'] ) );
}

/**
 * Light or dark.
 */
function mipjl_field_look() {
	$looks = array(
		'light' => __( 'Light', 'mock-interview-practice-by-interviewwhisperer' ),
		'dark'  => __( 'Dark', 'mock-interview-practice-by-interviewwhisperer' ),
	);
	foreach ( $looks as $look => $name ) {
		printf(
			'<label style="margin-right:16px"><input type="radio" name="mipjl_options[look]" value="%1$s" %2$s> %3$s</label>',
			esc_attr( $look ),
			checked( mipjl_options()['look'], $look, false ),
			esc_html( $name )
		);
	}
}

/**
 * The page.
 */
function mipjl_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
		<p><?php esc_html_e( 'A visitor who presses the button gets the questions that this job ad brings up and answers them out loud. Nothing loads before the press.', 'mock-interview-practice-by-interviewwhisperer' ); ?></p>
		<form action="options.php" method="post">
			<?php
			settings_fields( 'mipjl' );
			do_settings_sections( 'mipjl' );
			submit_button();
			?>
		</form>
		<h2><?php esc_html_e( 'What leaves the browser', 'mock-interview-practice-by-interviewwhisperer' ); ?></h2>
		<p>
			<?php esc_html_e( 'The practice page comes from interviewwhisperer.app, our free service, in a frame. The text of the job stays in the visitor\'s browser, and so do the answers. The visitor\'s own browser turns the voice into text. We count that a practice was started, without a name.', 'mock-interview-practice-by-interviewwhisperer' ); ?>
			<a href="https://interviewwhisperer.app/privacy" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Privacy', 'mock-interview-practice-by-interviewwhisperer' ); ?></a>,
			<a href="https://interviewwhisperer.app/terms" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Terms', 'mock-interview-practice-by-interviewwhisperer' ); ?></a>
		</p>
	</div>
	<?php
}
