<?php
// Fetch all questions and group by assigned set
$sets = get_posts(['post_type' => 'rating_set', 'numberposts' => -1, 'orderby' => 'title', 'order' => 'ASC']);
$questions = get_posts(['post_type' => 'rating_question', 'numberposts' => -1, 'orderby' => 'title', 'order' => 'ASC']);

$grouped_questions = [];
foreach ($questions as $question) {
    $set_id = get_post_meta($question->ID, 'wpra_assigned_set', true);
    if (!isset($grouped_questions[$set_id])) {
        $grouped_questions[$set_id] = [];
    }
    $grouped_questions[$set_id][] = $question;
}
?>


<div id="wpra-rating-form">
    <form id="ratingForm">
        <!-- Step 1: User Info -->
        <div class="wpra-step wpra-step-0">
            <h3>Enter Your Details</h3>
            <label>First Name:<br><input type="text" name="first_name" required></label><br>
            <label>Email:<br><input type="email" name="email" required></label><br>
            <label>Mobile:<br><input type="tel" name="mobile" required></label><br>
            <button type="button" class="wpra-next">Start Now</button>
        </div>

        <?php
        $step = 1;
        foreach ($sets as $set):
            $set_id = $set->ID;
            $set_title = $set->post_title;
            $set_questions = $grouped_questions[$set_id] ?? [];

            echo "<div class='wpra-step wpra-step-{$step}' style='display:none;'>";
            echo "<h3>{$set_title}</h3>";

            foreach ($set_questions as $index => $q) {
                $qid = $q->ID;
                echo "<label>{$q->post_title}<br>";
                echo "<input type='number' step='0.1' min='1' max='5' name='rating[{$set_id}][{$qid}]' required></label><br>";
            }

            if ($step < count($sets)) {
                echo "<button type='button' class='wpra-next'>Next</button>";
            } else {
                echo "<button type='submit'>Submit</button>";
            }

            echo "</div>";
            $step++;
        endforeach;
        ?>
    </form>

    <div id="wpra-results" style="display:none;">
        <h3>Thank you! Here are your results:</h3>
        <div id="wpra-score-bars"></div>
    </div>
</div>
