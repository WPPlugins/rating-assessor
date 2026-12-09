=== Rating Assessor ===
Contributors: sachinrajcp123  
Tags: rating, scoring, quiz, assessment, chart  
Requires at least: 5.0  
Tested up to: 7.2  
Requires PHP: 7.2  
Stable tag: 1.0  
License: GPLv2 or later  
License URI: https://www.gnu.org/licenses/gpl-2.0.html  


A custom rating system plugin with multi-question assessments, score calculation, graphical result display, and email notifications.

== Description ==

**Rating Assessor** is a powerful and interactive WordPress plugin for creating and managing custom rating forms. It allows you to define sets of questions, collect user ratings, calculate scores, and display results visually using Chart.js. After form submission, both the admin and the user receive detailed results via email.

**Key Features:**

- Dynamic rating form with custom question management.
- Rating input from 1.0 to 5.0 for each question.
- AJAX-based form submission for seamless UX.
- Result visualization using Chart.js bar graph.
- Automatic email delivery of results to user and admin.
- Shortcode support to display form anywhere.
- Simple and lightweight — no third-party dependencies.

== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/rating-assessor` directory or install via the WordPress plugin repository.
2. Activate the plugin through the 'Plugins' screen in WordPress.
3. Create a Rating Set under the **Rating Sets** post type.
4. Add questions under the **Rating Questions** post type and link them to a Rating Set.
5. Use the `[rating_assessor_form]` shortcode on any post or page to show the form.

== Frequently Asked Questions ==

= Can I customize the form layout? =  
Yes, the plugin’s HTML structure and styling are fully customizable. Check the `/assets/css/style.css` file to edit or override styles as needed.

= Can I have multiple rating forms? =  
Currently, the plugin supports a single rating set per form. Multi-form support is planned for future updates.

= What happens after the form is submitted? =  
User responses are processed via AJAX, a bar graph of their scores is displayed, and a detailed email is sent to both the admin and the user with the results.

== Screenshots ==

1. Frontend rating form
2. Admin rating questions
3. Visual bar chart result
4. Email summary example

== Changelog ==

= 1.0 =
* Initial release with full rating form functionality, score visualization, and email notifications.

== Upgrade Notice ==

= 1.0 =
First release — includes basic rating system with graphical results and email support.
