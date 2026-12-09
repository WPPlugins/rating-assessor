jQuery(document).ready(function($) {
    let currentStep = 0;
    const totalSteps = $('.wpra-step').length;

    function showStep(step) {
        $('.wpra-step').hide();
        $('.wpra-step-' + step).show();
    }

    showStep(currentStep);

    $('.wpra-next').on('click', function() {
        let inputs = $('.wpra-step-' + currentStep + ' input[required]');
        let valid = true;
        inputs.each(function() {
            if (!$(this).val()) {
                $(this).css('border', '1px solid red');
                valid = false;
            } else {
                $(this).css('border', '');
            }
        });

        if (valid) {
            currentStep++;
            showStep(currentStep);
        }
    });

    $('#ratingForm').on('submit', function(e) {
        e.preventDefault();

        let formData = $(this).serialize();

        $.ajax({
            url: wpra_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'submit_rating_form',
                nonce: wpra_ajax.nonce,
                data: formData,
            },
            success: function(response) {
                $('#ratingForm').hide();
                $('#wpra-results').show();
                $('#wpra-score-bars').html(response);
            }
        });
    });
});
