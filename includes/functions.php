<?php
// Register Rating Set CPT
function wpra_register_rating_set_cpt() {
    register_post_type('rating_set', [
        'label' => 'Rating Sets',
        'public' => true,
        'show_in_menu' => true,
        'supports' => ['title'],
        'menu_icon' => 'dashicons-index-card',
    ]);
}
add_action('init', 'wpra_register_rating_set_cpt');

// Register Rating Question CPT
function wpra_register_rating_question_cpt() {
    register_post_type('rating_question', [
        'label' => 'Rating Questions',
        'public' => true,
        'show_in_menu' => true,
        'supports' => ['title'],
        'menu_icon' => 'dashicons-feedback',
    ]);
}
add_action('init', 'wpra_register_rating_question_cpt');

// Add Metabox: Assign to Rating Set
function wpra_add_question_metabox() {
    add_meta_box(
        'wpra_question_meta',
        'Question Details',
        'wpra_question_metabox_callback',
        'rating_question',
        'normal',
        'default'
    );
}
add_action('add_meta_boxes', 'wpra_add_question_metabox');

function wpra_question_metabox_callback($post) {
    $assigned_set = get_post_meta($post->ID, 'wpra_assigned_set', true);
    $sets = get_posts(['post_type' => 'rating_set', 'numberposts' => -1]);

    echo '<label for="wpra_assigned_set">Assign to Set:</label>';
    echo '<select name="wpra_assigned_set" id="wpra_assigned_set">';
    foreach ($sets as $set) {
        $selected = selected($assigned_set, $set->ID, false);
        echo "<option value='{$set->ID}' {$selected}>{$set->post_title}</option>";
    }
    echo '</select>';
}

function wpra_save_question_meta($post_id) {
    if (isset($_POST['wpra_assigned_set'])) {
        update_post_meta($post_id, 'wpra_assigned_set', sanitize_text_field($_POST['wpra_assigned_set']));
    }
}
add_action('save_post', 'wpra_save_question_meta');
