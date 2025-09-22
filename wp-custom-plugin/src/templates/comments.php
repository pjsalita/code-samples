<?php

// Do not delete these lines
if (!empty($_SERVER['SCRIPT_FILENAME']) && 'comments.php' == basename($_SERVER['SCRIPT_FILENAME'])) die('Please do not load this page directly. Thanks!');
if (post_password_required()) {
?>
    <p><?php _e('This post is password protected. Enter the password to view comments.', 'conquerwptheme'); ?></p>
<?php
    return;
}

function theme_comment($comment, $args, $depth)
{
    $GLOBALS['comment'] = $comment;
?>
    <div class="comments">
        <div class="meta" id="comment-<?php comment_ID(); ?>">
            <span class="posted-by"><?php show_comment_author_name($comment->comment_author); ?></span>
            <div class="review-date">
                <time class="posted-date" datetime="<?php comment_date('Y-m-d g:i'); ?>"><?php comment_date('F d, Y'); ?></time>
                <?php $rating = get_comment_meta($comment->comment_ID, 'cf_rating', true);
                if ($rating > 0) echo get_rating_html($rating); ?>
            </div>
        </div>
        <?php if ($comment->comment_approved == '0') : ?>
            <p><?php _e('Your comment is awaiting moderation.', 'conquerwptheme'); ?></p>
        <?php else : ?>
            <?php comment_text(); ?>
        <?php endif; ?>
    <?php }

function theme_comment_end()
{ ?>
    </div>
<?php }

function directory_comment_form($args = array(), $post_id = null)
{
    if (null === $post_id) $post_id = get_the_ID();
    if (! comments_open($post_id)) {
        do_action('comment_form_comments_closed');
        return;
    }

    $commenter = wp_get_current_commenter();
    $user = wp_get_current_user();
    $user_identity = $user->exists() ? $user->display_name : '';
    $args = wp_parse_args($args);
    if (! isset($args['format'])) $args['format'] = current_theme_supports('html5', 'comment-form') ? 'html5' : 'xhtml';

    $req      = get_option('require_name_email');
    $html_req = ($req ? " required='required'" : '');
    $html5    = 'html5' === $args['format'];
    $consent  = empty($commenter['comment_author_email']) ? '' : ' checked="checked"';
    $fields   =  array(
        'author'  => '<p class="comment-form-author">' . '<label for="author">' . __('Name') . ($req ? ' <span class="required">*</span>' : '') . '</label> ' .
            '<input id="author" name="author" type="text" value="' . esc_attr($commenter['comment_author']) . '" size="30" maxlength="245"' . $html_req . ' /></p>',
        'email'   => '<p class="comment-form-email"><label for="email">' . __('Email') . ($req ? ' <span class="required">*</span>' : '') . '</label> ' .
            '<input id="email" name="email" ' . ($html5 ? 'type="email"' : 'type="text"') . ' value="' . esc_attr($commenter['comment_author_email']) . '" size="30" maxlength="100" aria-describedby="email-notes"' . $html_req . ' /></p>',
        'url'     => '<p class="comment-form-url"><label for="url">' . __('Website') . '</label> ' .
            '<input id="url" name="url" ' . ($html5 ? 'type="url"' : 'type="text"') . ' value="' . esc_attr($commenter['comment_author_url']) . '" size="30" maxlength="200" /></p>',
        'cookies' => '<p class="comment-form-cookies-consent"><input id="wp-comment-cookies-consent" name="wp-comment-cookies-consent" type="checkbox" value="yes"' . $consent . ' />' .
            '<label for="wp-comment-cookies-consent">' . __('Save my name, email, and website in this browser for the next time I comment.') . '</label></p>',
    );

    $required_text = sprintf(' ' . __('Required fields are marked %s'), '<span class="required">*</span>');
    $fields = apply_filters('comment_form_default_fields', $fields);
    $ga4 = "gtag('event', 'comment', { 'event_category': 'comment', 'event_action': 'submit' });";
    $ga = "javascript:ga('send', 'event', 'comment', 'submit');$ga4";
    $defaults = array(
        'fields'               => $fields,
        'comment_field'        => '<p class="comment-form-comment">
      <textarea id="comment" name="comment" cols="45" rows="8" maxlength="65525" minlength="1" required="required" ></textarea>
		<span visible-when-invalid="valueMissing"  validation-for="show-all-on-submit-message">Briefly describe the problem</span>
							<span visible-when-invalid="patternMismatch" validation-for="show-all-on-submit-message">Briefly describe the problem</span></p>',
        'must_log_in'          => '<p class="must-log-in">' . sprintf(
            __('You must be <a href="%s">logged in</a> to post a comment.'),
            wp_login_url(apply_filters('the_permalink', get_permalink($post_id), $post_id))
        ) . '</p>',
        'logged_in_as'         => '<p class="logged-in-as">' . sprintf(
            __('<a href="%1$s" aria-label="%2$s">Logged in as %3$s</a>. <a href="%4$s">Log out?</a>'),
            get_edit_user_link(),
            esc_attr(sprintf(__('Logged in as %s. Edit your profile.'), $user_identity)),
            $user_identity,
            wp_logout_url(apply_filters('the_permalink', get_permalink($post_id), $post_id))
        ) . '</p>',
        'comment_notes_before' => '<p class="comment-notes"><span id="email-notes">' . __('Your email address will not be published.') . '</span>' . ($req ? $required_text : '') . '</p>',
        'comment_notes_after'  => '',
        'action'               => site_url('/wp-comments-post.php'),
        'id_form'              => 'commentform',
        'id_submit'            => 'submit',
        'class_form'           => 'comment-form',
        'class_submit'         => 'submit',
        'name_submit'          => 'commentsubmit',
        'title_reply'          => __('Leave a Reply'),
        'title_reply_to'       => __('Leave a Reply to %s'),
        'title_reply_before'   => '<h2 id="reply-title" class="comment-reply-title">',
        'title_reply_after'    => '</h2>',
        'cancel_reply_before'  => ' <small>',
        'cancel_reply_after'   => '</small>',
        'cancel_reply_link'    => __('Cancel reply'),
        'label_submit'         => __('Post Comment'),
        'submit_button'        => '<input name="%1$s" type="submit" onclick="' . $ga . '" id="%2$s" class="%3$s" value="%4$s" />',
        'submit_field'         => '<p class="form-submit">%1$s %2$s</p>',
        'format'               => 'xhtml',
    );
    $args = wp_parse_args($args, apply_filters('comment_form_defaults', $defaults));
    $args = array_merge($defaults, $args);
    do_action('comment_form_before');
?>
    <div class="comments-holder">
        <div id="respond" class="comment-respond">
            <?php
            if (get_option('comment_registration') && !is_user_logged_in()) :
                echo $args['must_log_in'];
                do_action('comment_form_must_log_in_after');
            else : ?>
                <form action="<?php echo esc_url($args['action']); ?>" method="post" id="<?php echo esc_attr($args['id_form']); ?>" class="<?php echo esc_attr($args['class_form']);  ?>" <?php if (isset($_GET['moderation-hash'])) echo ' hidden'; ?> <?php echo $html5 ? ' novalidate' : ''; ?>>
                    <input type="hidden" name="landingpage" value="<?php echo get_permalink($post_id) ?>">
                    <?php custom_comment_form($post_id, $args, $commenter, $user_identity);
                    //do_action( 'comment_form', $post_id );
                    if (isset($_GET['msg']) && $_GET['msg'] != 'success') {
                        echo '<p class="error">' . $_GET['msg'] . '</p>';
                    }    ?>

                </form>
            <?php endif; ?>
        </div><!-- #respond -->
    </div>
<?php
    do_action('comment_form_after');
}
?>


<?php if (comments_open()) : ?>
    <div class="comments-block">
        <div class="ctnr">
            <div class="two-cols">
                <div class="col">
                    <div class="comments-holder">
                        <div <?php if ((isset($_GET['msg']) && $_GET['msg'] == 'success') ||  (isset($_GET['moderation-hash']))) echo ' hidden '; ?>>
                            <h2 class="m0"><?php comments_number(__('BE THE FIRST TO COMMENT', 'conquerwptheme'), __('1 Community Comment', 'conquerwptheme'), __('% Community Comments', 'conquerwptheme')); ?></h2>
                            <span class="title"><?php comments_number(__('', 'conquerwptheme'), __('Recent Comments:', 'conquerwptheme'), __('Recent Comments:', 'conquerwptheme')); ?></span>
                        </div>
                        <?php if (have_comments()) : ?>
                            <div class="comments-frame">
                                <?php wp_list_comments(array(
                                    'callback'     => 'theme_comment',
                                    'end-callback' => 'theme_comment_end',
                                    'style'        => 'ul',
                                )); ?>
                            </div>
                            <?php if ($comments_links = paginate_comments_links(array('echo' => false))): ?>
                                <div class="navigation-comments">
                                    <?php echo $comments_links; ?>
                                </div>
                            <?php endif; ?>

                        <?php endif; ?>
                    </div>
                </div>
                <div class="col">
                    <?php
                    $title_reply = __('Add Your Comment', 'conquerwptheme');

                    if (get_field("comment_notes_after", "option")) {
                        $comment_notes_after = get_field("comment_notes_after", "option");
                    } else {
                        $comment_notes_after = __('You may use these <abbr title="HyperText Markup Language">HTML</abbr> tags and attributes: <code>' . allowed_tags() . '</code>');
                    }

                    if (get_field("cf_comment_label", "option")) {
                        $comment_label = get_field("cf_comment_label", "option");
                    } else {
                        $comment_label = __('Comment', 'conquerwptheme');
                    }

                    if (get_field('comment_placeholder', 'option')) {
                        $comment_placeholder = get_field('comment_placeholder', 'option');
                    } else {
                        $comment_placeholder = '';
                    }

                    if (get_field('post_comment', 'option')) {
                        $post_comment = get_field('post_comment', 'option');
                    } else {
                        $post_comment = __('Post Comment', 'conquerwptheme');
                    }

                    if (get_field('leave_a_reply_text', 'option')) {
                        $leave_a_reply_text = get_field('leave_a_reply_text', 'option');
                    } else {
                        $leave_a_reply_text = '';
                    }


                    if (get_field('intro_replay_section', 'option')) {
                        $intro_section = get_field('intro_replay_section', 'option');
                    } else {
                        $intro_section = '';
                    }
                    $er_msg_text = get_field('er_msg_text', 'option') ? get_field('er_msg_text', 'option') : __('Briefly describe the problem', 'conquerwptheme');
                    $er_msg_text_pattern = get_field('er_msg_text_pattern', 'option') ? get_field('er_msg_text_pattern', 'option') : __('Briefly describe the problem.', 'conquerwptheme');

                    $args = array(
                        'id_form'           => 'commentform',
                        'class_form'        => 'c-f hide-inputs',
                        'id_submit'         => 'submit',
                        'class_submit'      => 'submit',
                        'name_submit'       => 'submit',
                        'title_reply'       => '<strong>' . $title_reply . '</strong>',
                        'title_reply_to'    => __('Leave a Reply to %s'),
                        'cancel_reply_link' => __('Cancel Reply'),
                        'label_submit'      => $post_comment,
                        'format'            => 'xhtml',
                        'comment_field' =>  '<p class="comment-form-comment"><textarea id="comment" placeholder="' . $comment_placeholder . '" name="comment" cols="45" rows="8" data-required="true" data-min="23" maxlength="65525">' .
                            '</textarea>
			<span class="error-message">
				' . warning_img() . '
				<span class="text">' . $er_msg_text . '</span>
			</span></p>',

                        'must_log_in' => '<p class="must-log-in">' .
                            sprintf(
                                __('You must be <a href="%s">logged in</a> to post a comment.'),
                                wp_login_url(apply_filters('the_permalink', get_permalink()))
                            ) . '</p>',

                        'logged_in_as' => '<p class="logged-in-as">' .
                            sprintf(
                                __('Logged in as <a href="%1$s">%2$s</a>. <a href="%3$s" title="Log out of this account">Log out?</a>'),
                                admin_url('profile.php'),
                                $user_identity,
                                wp_logout_url(apply_filters('the_permalink', get_permalink()))
                            ) . '</p>',
                        'comment_notes_before' => '',
                        'comment_notes_after' => '<p class="form-allowed-tags">' . $comment_notes_after . '</p>',
                    );
                    if ((isset($_GET['msg']) && $_GET['msg'] == 'success') ||  (isset($_GET['moderation-hash']))) {
                        if (is_user_logged_in()) {
                            echo do_shortcode('[promo_msg color="blue" text="Submitted!" smalltext="Your comment has been successfully posted." img="icon-more"]');
                        } else {
                            if (get_option('comment_moderation')) {
                                echo do_shortcode('[promo_msg color="blue" text="Submitted!" smalltext="Your comment has been successfully added and is awaiting moderation." img="icon-more"]');
                            } else {
                                echo do_shortcode('[promo_msg color="blue" text="Submitted!" smalltext="Your comment has been successfully posted." img="icon-more"]');
                            }
                        }
                    }
                    if (get_field('cform_status', 'option') || isset($_GET['wpcommentform']) && $_GET['wpcommentform'] == 'show') {
                        directory_comment_form($args);
                    }
                    ?>
                </div>
            </div>

        </div>
    </div>
<?php endif; ?>