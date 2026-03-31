<?php
/**
 * Plugin Name: LearnPress Stats Dashboard
 * Plugin URI: https://example.com/learnpress-stats-dashboard
 * Description: A plugin to display LearnPress statistics on the WordPress Dashboard.
 * Version: 1.0.0
 * Author: Your Name
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: lp-stats-addon
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Hook into admin menu to add stats page
add_action('admin_menu', 'lp_stats_addon_menu');

function lp_stats_addon_menu() {
    add_menu_page(
        'LearnPress Stats',
        'LP Stats',
        'manage_options',
        'lp-stats-dashboard',
        'lp_stats_dashboard_page',
        'dashicons-chart-bar',
        30
    );
}

// Function to display the stats page
function lp_stats_dashboard_page() {
    echo '<div class="wrap">';
    echo '<h1>LearnPress Statistics Dashboard</h1>';
    echo '<table class="widefat fixed" cellspacing="0">';
    echo '<thead>';
    echo '<tr>';
    echo '<th>Statistic</th>';
    echo '<th>Value</th>';
    echo '</tr>';
    echo '</thead>';
    echo '<tbody>';

    // Total Courses
    $total_courses = lp_stats_get_total_courses();
    echo '<tr>';
    echo '<td>Total Courses</td>';
    echo '<td>' . $total_courses . '</td>';
    echo '</tr>';

    // Total Students
    $total_students = lp_stats_get_total_students();
    echo '<tr>';
    echo '<td>Total Students</td>';
    echo '<td>' . $total_students . '</td>';
    echo '</tr>';

    // Completed Courses
    $completed_courses = lp_stats_get_completed_courses();
    echo '<tr>';
    echo '<td>Completed Courses</td>';
    echo '<td>' . $completed_courses . '</td>';
    echo '</tr>';

    echo '</tbody>';
    echo '</table>';
    echo '</div>';
}

// Function to get total courses
function lp_stats_get_total_courses() {
    $courses = get_posts(array(
        'post_type' => 'lp_course',
        'numberposts' => -1,
        'post_status' => 'publish'
    ));
    return count($courses);
}

// Function to get total students
function lp_stats_get_total_students() {
    $students = get_users(array(
        'role' => 'lp_student',
        'count_total' => true
    ));
    return $students;
}

// Function to get completed courses count
function lp_stats_get_completed_courses() {
    global $wpdb;
    $table = $wpdb->prefix . 'learnpress_user_items';
    $count = $wpdb->get_var($wpdb->prepare(
        "SELECT COUNT(*) FROM $table WHERE item_type = %s AND status = %s",
        'lp_course',
        'completed'
    ));
    return $count;
}
?>