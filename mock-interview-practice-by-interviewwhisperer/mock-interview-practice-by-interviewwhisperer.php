<?php
/**
 * Plugin Name:       Mock Interview Practice by InterviewWhisperer
 * Plugin URI:        https://interviewwhisperer.app/interview-practice-for-job-boards
 * Description:       Adds a "Practice the interview" button to your job listings. Applicants see the questions that this job ad brings up and answer them out loud, in their browser.
 * Version:           1.0.1
 * Requires at least: 6.4
 * Requires PHP:      7.4
 * Author:            Quiet Intelligence
 * Author URI:        https://interviewwhisperer.app
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       mock-interview-practice-by-interviewwhisperer
 *
 * @package MockInterviewPractice
 */

defined( 'ABSPATH' ) || exit;

define( 'MIPJL_VERSION', '1.0.1' );
define( 'MIPJL_FILE', __FILE__ );

require_once __DIR__ . '/includes/button.php';
require_once __DIR__ . '/includes/settings.php';

add_action( 'init', 'mipjl_register' );
add_filter( 'the_content', 'mipjl_after_job', 99 );
add_action( 'jobwp_single_after_body_container', 'mipjl_print_after_job' );
add_action( 'job-postings/single/after_fields', 'mipjl_print_after_job' );
add_shortcode( 'mock_interview_practice', 'mipjl_shortcode' );

add_action( 'admin_init', 'mipjl_register_settings' );
add_action( 'admin_menu', 'mipjl_add_settings_page' );
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'mipjl_settings_link' );
