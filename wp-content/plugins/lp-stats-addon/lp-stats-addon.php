<?php
/**
 * Plugin Name: LearnPress Stats Dashboard
 * Plugin URI: https://example.com/learnpress-stats-dashboard
 * Description: A plugin to display LearnPress statistics on the WordPress Dashboard and add custom features like notification bar, course info shortcode, and custom styles.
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

// Yêu cầu 1: Notification Bar
function lp_notification_bar() {
    $user = wp_get_current_user();
    if ($user->ID) {
        $message = "Chào " . $user->display_name . ", bạn đã sẵn sàng bắt đầu bài học hôm nay chưa?";
    } else {
        $message = "Đăng nhập để lưu tiến độ học tập!";
    }
    echo '<div class="lp-notification-bar" style="background: #f0f0f0; padding: 10px; text-align: center; margin-bottom: 20px; border: 1px solid #ccc;">' . $message . '</div>';
}
add_action('learn-press/course-content-summary', 'lp_notification_bar', 1);

// Yêu cầu 2: Shortcode [lp_course_info id="xxx"]
function lp_course_info_shortcode($atts) {
    $atts = shortcode_atts(array('id' => ''), $atts);
    $course_id = intval($atts['id']);
    if (!$course_id) {
        return 'Không có ID khóa học được cung cấp.';
    }
    $course = get_post($course_id);
    if (!$course || $course->post_type != 'lp_course') {
        return 'ID khóa học không hợp lệ.';
    }
    // Số lượng bài học
    $lesson_count = 0;
    if (function_exists('learn_press_get_course_curriculum')) {
        $curriculum = learn_press_get_course_curriculum($course_id);
        foreach ($curriculum as $section) {
            if (isset($section['items'])) {
                $lesson_count += count($section['items']);
            }
        }
    } else {
        // Fallback
        $lessons = get_posts(array(
            'post_type' => 'lp_lesson',
            'meta_query' => array(
                array(
                    'key' => '_lp_course',
                    'value' => $course_id,
                    'compare' => '='
                )
            ),
            'numberposts' => -1,
            'post_status' => 'publish'
        ));
        $lesson_count = count($lessons);
    }
    // Tổng thời gian
    $duration = get_post_meta($course_id, '_lp_duration', true);
    if (!$duration) {
        $duration = 'Chưa xác định';
    }
    // Trạng thái người dùng
    $user_id = get_current_user_id();
    $status = 'Chưa đăng ký';
    if ($user_id) {
        if (function_exists('learn_press_get_user_course_data')) {
            $user_course = learn_press_get_user_course_data($user_id, $course_id);
            if ($user_course) {
                $course_status = $user_course->get_status();
                if ($course_status == 'completed') {
                    $status = 'Đã hoàn thành';
                } elseif ($course_status == 'enrolled') {
                    $status = 'Đã đăng ký';
                }
            }
        }
    }
    $output = '<div class="lp-course-info" style="border: 1px solid #ddd; padding: 10px; margin: 10px 0;">';
    $output .= '<h4>Thông tin khóa học: ' . get_the_title($course_id) . '</h4>';
    $output .= '<p><strong>Số lượng bài học:</strong> ' . $lesson_count . '</p>';
    $output .= '<p><strong>Tổng thời gian:</strong> ' . $duration . '</p>';
    $output .= '<p><strong>Trạng thái:</strong> ' . $status . '</p>';
    $output .= '</div>';
    return $output;
}
add_shortcode('lp_course_info', 'lp_course_info_shortcode');

// Yêu cầu 3: Custom CSS
function lp_custom_styles() {
    $css = '
        .lp-button.lp-enroll-course,
        .lp-button.enroll-course,
        button.lp-enroll-course,
        .enroll-course {
            background-color: #ff6600 !important; /* Cam */
            color: #fff !important;
        }
        .lp-button.lp-finish-course,
        .lp-button.finish-course,
        button.lp-finish-course,
        .finish-course {
            background-color: #009900 !important; /* Xanh lá */
            color: #fff !important;
        }
    ';
    wp_add_inline_style('learnpress', $css);
}
add_action('wp_enqueue_scripts', 'lp_custom_styles');
?>