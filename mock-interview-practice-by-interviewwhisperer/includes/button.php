<?php
/**
 * The button, the block and the shortcode.
 *
 * @package MockInterviewPractice
 */

defined( 'ABSPATH' ) || exit;

/**
 * The post types of well known job plugins.
 *
 * @return string[]
 */
function mipjl_known_types() {
	return array( 'job_listing', 'awsm_job_openings', 'jobpost', 'jobs', 'jobwp', 'jb-job' );
}

/**
 * The settings, with the defaults for what was never saved.
 *
 * @return array{types: string[], label: string, look: string}
 */
function mipjl_options() {
	$saved = get_option( 'mipjl_options', array() );
	return wp_parse_args(
		is_array( $saved ) ? $saved : array(),
		array(
			'types' => mipjl_known_types(),
			'label' => __( 'Practice the interview for this job', 'mock-interview-practice-by-interviewwhisperer' ),
			'look'  => 'light',
		)
	);
}

/**
 * Register the script, the style and the block. Nothing is loaded on a page without a button.
 */
function mipjl_register() {
	wp_register_style( 'mipjl', plugins_url( 'assets/practice.css', MIPJL_FILE ), array(), MIPJL_VERSION );
	wp_register_script(
		'mipjl',
		plugins_url( 'assets/practice.js', MIPJL_FILE ),
		array(),
		MIPJL_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
	wp_register_script(
		'mipjl-block',
		plugins_url( 'block/block.js', MIPJL_FILE ),
		array( 'wp-blocks', 'wp-block-editor', 'wp-components', 'wp-element', 'wp-i18n' ),
		MIPJL_VERSION,
		true
	);
	wp_set_script_translations( 'mipjl-block', 'mock-interview-practice-by-interviewwhisperer' );
	register_block_type( dirname( MIPJL_FILE ) . '/block', array( 'render_callback' => 'mipjl_render_block' ) );
}

/**
 * The address of the practice page.
 *
 * @return string
 */
function mipjl_service_url() {
	/**
	 * Filters the address of the service, for tests with a local copy.
	 *
	 * @param string $url The address without a slash at the end.
	 */
	return untrailingslashit( apply_filters( 'mipjl_service_url', 'https://interviewwhisperer.app' ) );
}

/**
 * The text of a job as plain lines, without shortcodes and tags.
 *
 * @param WP_Post $post The job.
 * @return string
 */
function mipjl_plain_text( $post ) {
	$text = strip_shortcodes( $post->post_content );
	$text = preg_replace( '#<(?:br|/p|/li|/h[1-6]|/div|/tr)\b[^>]*>#i', "\n", $text );
	$text = html_entity_decode( wp_strip_all_tags( $text ), ENT_QUOTES, 'UTF-8' );
	$text = preg_replace( array( '/[ \t\x{00a0}]+/u', '/\s*\n\s*/u' ), array( ' ', "\n" ), $text );
	return trim( mb_substr( (string) $text, 0, 8000 ) );
}

/**
 * The button and the empty place for the practice page.
 *
 * @param array $data {
 *     What the practice is about.
 *
 *     @type string   $label     The words on the button.
 *     @type string   $title     The title of the job.
 *     @type string   $ad        The text of the job ad.
 *     @type string   $field     One of our fields, when there is no job ad.
 *     @type string[] $questions Own questions, when there is no job ad.
 * }
 * @param string $wrapper Attributes of the outer element, from get_block_wrapper_attributes().
 * @return string
 */
function mipjl_button( $data, $wrapper = 'class="mipjl"' ) {
	$options = mipjl_options();
	$label   = empty( $data['label'] ) ? $options['label'] : $data['label'];
	$id      = wp_unique_id( 'mipjl-' );
	wp_enqueue_style( 'mipjl' );
	wp_enqueue_script( 'mipjl' );
	return sprintf(
		'<div %1$s data-mipjl="%2$s"><button type="button" class="mipjl-button wp-element-button" aria-expanded="false" aria-controls="%3$s">%4$s</button><div class="mipjl-place" id="%3$s" hidden></div></div>',
		$wrapper,
		esc_attr(
			wp_json_encode(
				array(
					'url'       => mipjl_service_url(),
					'look'      => $options['look'],
					'name'      => $label,
					'title'     => isset( $data['title'] ) ? $data['title'] : '',
					'ad'        => isset( $data['ad'] ) ? $data['ad'] : '',
					'field'     => isset( $data['field'] ) ? $data['field'] : '',
					'questions' => isset( $data['questions'] ) ? array_values( $data['questions'] ) : array(),
				)
			)
		),
		esc_attr( $id ),
		esc_html( $label )
	);
}

/**
 * What the practice on this page is about: the job, when the page is a job.
 *
 * @return array
 */
function mipjl_data_of_page() {
	$post = get_post();
	if ( ! $post || ! in_array( $post->post_type, mipjl_options()['types'], true ) || post_password_required( $post ) ) {
		return array();
	}
	return array(
		'title' => html_entity_decode( wp_strip_all_tags( get_the_title( $post ) ), ENT_QUOTES, 'UTF-8' ),
		'ad'    => mipjl_plain_text( $post ),
	);
}

/**
 * The button for the job of this page, or nothing when the page is no job or has the button already.
 *
 * @return string
 */
function mipjl_job_button() {
	$types = mipjl_options()['types'];
	$post  = get_post();
	if ( ! $types || ! $post || is_feed() || ! is_singular( $types ) ) {
		return '';
	}
	if ( has_block( 'mipjl/practice', $post ) || has_shortcode( $post->post_content, 'mock_interview_practice' ) ) {
		return '';
	}
	$data = mipjl_data_of_page();
	return $data ? mipjl_button( $data ) : '';
}

/**
 * Put the button at the end of a job listing.
 *
 * Some job plugins run the content filter again inside their own template. Then only the outer run adds the button.
 *
 * @param string $content The content of the post.
 * @return string
 */
function mipjl_after_job( $content ) {
	global $wp_current_filter;
	$inside = count( array_keys( (array) $wp_current_filter, 'the_content', true ) ) > 1;
	if ( $inside || ! in_the_loop() || ! is_main_query() || false !== strpos( $content, 'data-mipjl=' ) ) {
		return $content;
	}
	return $content . mipjl_job_button();
}

/**
 * The same for job plugins with a template of their own that has no content filter.
 */
function mipjl_print_after_job() {
	echo wp_kses(
		mipjl_job_button(),
		array(
			'div'    => array(
				'class'      => true,
				'id'         => true,
				'hidden'     => true,
				'data-mipjl' => true,
			),
			'button' => array(
				'type'          => true,
				'class'         => true,
				'aria-expanded' => true,
				'aria-controls' => true,
			),
		)
	);
}

/**
 * Own questions, one in each line.
 *
 * @param string $text The lines.
 * @return string[]
 */
function mipjl_questions( $text ) {
	$lines = array_filter( array_map( 'trim', preg_split( '/[\r\n|]+/', wp_strip_all_tags( $text ) ) ) );
	return array_slice( array_map( 'mipjl_short', $lines ), 0, 40 );
}

/**
 * A question has at most 240 characters on the practice page.
 *
 * @param string $line A question.
 * @return string
 */
function mipjl_short( $line ) {
	return mb_substr( $line, 0, 240 );
}

/**
 * The data for the block and the shortcode: own questions first, then a field, then the job of the page.
 *
 * @param array $given The attributes.
 * @return array
 */
function mipjl_data_of_attributes( $given ) {
	$data = array( 'label' => sanitize_text_field( $given['label'] ) );
	$own  = mipjl_questions( $given['questions'] );
	if ( $own ) {
		$data['questions'] = $own;
	} elseif ( '' !== $given['field'] ) {
		$data['field'] = sanitize_key( $given['field'] );
	} else {
		$data += mipjl_data_of_page();
	}
	return $data;
}

/**
 * [mock_interview_practice label="" field="" questions="First question|Second question"]
 *
 * @param array|string $atts The attributes.
 * @return string
 */
function mipjl_shortcode( $atts ) {
	$given = shortcode_atts(
		array(
			'label'     => '',
			'field'     => '',
			'questions' => '',
		),
		$atts,
		'mock_interview_practice'
	);
	return mipjl_button( mipjl_data_of_attributes( $given ) );
}

/**
 * The block on the page.
 *
 * @param array $attributes The attributes.
 * @return string
 */
function mipjl_render_block( $attributes ) {
	$given = wp_parse_args(
		$attributes,
		array(
			'label'     => '',
			'field'     => '',
			'questions' => '',
		)
	);
	return mipjl_button( mipjl_data_of_attributes( $given ), get_block_wrapper_attributes( array( 'class' => 'mipjl' ) ) );
}
