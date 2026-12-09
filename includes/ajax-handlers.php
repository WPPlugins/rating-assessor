<?php
if (!defined('ABSPATH')) exit;

add_action('wp_ajax_submit_rating_form', 'wpra_handle_rating_form');
add_action('wp_ajax_nopriv_submit_rating_form', 'wpra_handle_rating_form');

function wpra_handle_rating_form() {
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'wpra_nonce')) {
        wp_send_json_error('Security check failed');
    }

    parse_str($_POST['data'], $data);
    $name = sanitize_text_field($data['first_name']);
    $email = sanitize_email($data['email']);
    $mobile = sanitize_text_field($data['mobile']);
    $ratings = $data['rating'];

    $result_html = '<div style="max-width:700px; margin:0 auto; font-family:Arial,sans-serif;">';
    $total_score = 0;
    $total_questions = 0;

    foreach ($ratings as $set_id => $set_ratings) {
        $set_score = array_sum(array_map('floatval', $set_ratings));
        $question_count = count($set_ratings);
        $total_questions += $question_count;
        $max_score = $question_count * 5;
        $percent = round(($set_score / $max_score) * 100);
        
        $result_html .= wpra_build_exact_gauge_chart(
            get_the_title($set_id),
            $set_score,
            $max_score,
            wpra_get_level($percent)
        );
        $total_score += $set_score;
    }

    $max_possible = $total_questions * 5;
    $overall_percent = round(($total_score / $max_possible) * 100);
    $result_html .= wpra_build_exact_gauge_chart(
        'Overall Score',
        $total_score,
        $max_possible,
        wpra_get_level($overall_percent),
        true
    );

    $result_html .= '</div>';

    // Email Content
    $email_subject = 'Assessment Results for ' . $name;
    $headers = ['Content-Type: text/html; charset=UTF-8'];

    $email_content = "
        <div style='font-family:Arial,sans-serif; max-width:700px; margin:auto;'>
            <h2 style='color:#333; text-align:center;'>Rating Summary for {$name}</h2>
            <p style='text-align:center; margin-bottom:30px;'>Email: {$email}<br>Mobile: {$mobile}</p>
            {$result_html}
        </div>
    ";

    wp_mail($email, $email_subject, $email_content, $headers);
    wp_mail(get_option('admin_email'), 'New Rating Submission from ' . $name, $email_content, $headers);

    wp_send_json($result_html);
}

function wpra_get_level($percent) {
    if ($percent < 40) return 'Beginner';
    if ($percent < 60) return 'Intermediate'; 
    if ($percent < 80) return 'Advanced';
    return 'Elite';
}

function wpra_build_exact_gauge_chart($title, $score, $max, $level, $is_overall = false) {
    $percent = min(100, round(($score / $max) * 100));
    $scale_numbers = $is_overall 
        ? [0, round($max*0.2), round($max*0.4), round($max*0.6), round($max*0.8), $max]
        : [0, 5, 10, 15, 20, 25];

    return "
    <div style='background:white; padding:25px; margin-bottom:30px; border-radius:8px; box-shadow:0 2px 10px rgba(0,0,0,0.05);" . ($is_overall ? " background:#f8f9fa; border:1px solid #e0e0e0;" : "") . "'>
        <h3 style='font-size:18px; color:#333; text-align:center; margin:0 0 20px; font-weight:600; border-bottom:1px solid #eee; padding-bottom:15px;'>{$title} - {$score}/{$max} ({$level})</h3>
        
        <!-- User Score -->
        <div style='height:16px; background:#3498db; width:{$percent}%; border-radius:8px; margin-bottom:8px; border:2px solid #2980b9;'></div>
        <div style='text-align:center; font-weight:bold; margin:0 0 25px; font-size:14px; color:#3498db;'>
            👤 Your Score: {$score}/{$max} ({$percent}%)
        </div>

        <!-- Level Ranges -->
        <div style='display:flex; height:12px; background:#f0f0f0; border-radius:6px; overflow:hidden; margin-bottom:25px;'>
            <div style='width:40%; background:#e74c3c;'></div>
            <div style='width:20%; background:#f39c12;'></div>
            <div style='width:20%; background:#f1c40f;'></div>
            <div style='width:20%; background:#2ecc71;'></div>
        </div>

        <!-- Level Indicators -->
        <div style='display:flex; justify-content:space-between; margin:15px 0 20px;'>
            <div style='text-align:center; font-size:12px; color:#e74c3c;'>🔴 <strong>Beginner</strong><br>(0-40%)</div>
            <div style='text-align:center; font-size:12px; color:#f39c12;'>🟠 <strong>Intermediate</strong><br>(40-60%)</div>
            <div style='text-align:center; font-size:12px; color:#f1c40f;'>🟡 <strong>Advanced</strong><br>(60-80%)</div>
            <div style='text-align:center; font-size:12px; color:#2ecc71;'>🟢 <strong>Elite</strong><br>(80-100%)</div>
        </div>

        <!-- Score Scale -->
        <div style='display:flex; justify-content:space-between; font-size:11px; color:#777; margin-top:5px;'>
            " . implode('', array_map(function($num) { return "<span>{$num}</span>"; }, $scale_numbers)) . "
        </div>

        <!-- Legend -->
        <div style='margin-top:25px; padding:15px; background:#f8f9fa; border-radius:6px; border-left:4px solid #3498db;'>
            <div style='margin-bottom:8px;'>🔷 <strong style='color:#3498db;'>Blue Bar</strong> shows <em>your</em> personal score</div>
            <div>🎯 <strong>Colored Background</strong> shows the different skill levels</div>
        </div>
    </div>";
}
