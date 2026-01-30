<?php
/**
 * The template for displaying Comments.
 *
 * The area of the page that contains comments and the comment form.
 * If the current post is protected by a password and the visitor has not yet
 * entered the password we will return early without loading the comments.
 */
if ( post_password_required() )
    return;
?>
  <?php if ( have_comments() ) : ?>
            <div class="tp-postbox-comment mb-115">
                <h2 class="tp-ff-jakarta fs-60 fs-sm-40 lh-1 ls-m-4 tp-text-common-black-3 mb-50 text-center"><?php comments_number( esc_html__('0 Comments', 'uncut'), esc_html__('1 Comment', 'uncut'), esc_html__('% Comments', 'uncut') ); ?></h2>
                <ul>
                    <?php wp_list_comments('callback=uncut_theme_comment'); ?>
                </ul>
            </div>
    <?php
        if ( get_comment_pages_count() > 1 && get_option( 'page_comments' ) ) :
    ?>
    <div class="pagination_area">
        <nav>
            <ul class="pagination">
                <li><?php paginate_comments_links( 
                        array(
                            'prev_text' => wp_specialchars_decode('<i class="fa-solid fa-arrow-left-long"></i>',ENT_QUOTES),
                            'next_text' => wp_specialchars_decode('<i class="fa-solid fa-arrow-right-long"></i>',ENT_QUOTES),
                        ));  
                    ?>
                </li>
            </ul>
       </nav>
    </div>
    <?php endif; ?>
    <!-- END PAGINATION --> 
    <?php endif; ?>  
    
    <?php
    if ( is_singular() ) wp_enqueue_script( "comment-reply" );
    $aria_req = ( $req ? " aria-required='true'" : '' );
    $comment_args = array(
        'class_form' => 'tp-postbox-cpr-form-inner',
        'title_reply' => '',
        'fields' => apply_filters( 'comment_form_default_fields', array(
            'author' =>
                '<div class="aaaa"><div class="row gx-0"><div class="col-lg-6 col-md-6">
                    <div class="tp-postbox-cpr-input-group">
                        <label class="tp-ff-jakarta fw-600 fs-18 ls-m-2 tp-text-common-black-3" for="author">' . esc_html__('Nice to meet you', 'uncut') . '</label>
                        <input class="input" type="text" id="author" name="author" placeholder="' . esc_attr__('What’s your name', 'uncut') . '" required />
                    </div>
                </div>',
            'email' =>
                '<div class="col-lg-6 col-md-6">
                    <div class="tp-postbox-cpr-input-group">
                        <label class="tp-ff-jakarta fw-600 fs-18 ls-m-2 tp-text-common-black-3" for="email">' . esc_html__('Email address', 'uncut') . '</label>
                        <input class="input" type="email" id="email" name="email" placeholder="' . esc_attr__('Your email address', 'uncut') . '" required />
                    </div>
                </div>',
            'phone' =>
                '<div class="col-lg-6 col-md-6">
                    <div class="tp-postbox-cpr-input-group">
                        <label class="tp-ff-jakarta fw-600 fs-18 ls-m-2 tp-text-common-black-3" for="number">' . esc_html__('Phone number', 'uncut') . '</label>
                        <input class="input" type="number" id="number" name="phone" placeholder="' . esc_attr__('Your phone number', 'uncut') . '" required />
                    </div>
                </div>',
            'url' =>
                '<div class="col-lg-6 col-md-6">
                    <div class="tp-postbox-cpr-input-group">
                        <label class="tp-ff-jakarta fw-600 fs-18 ls-m-2 tp-text-common-black-3" for="url">' . esc_html__('Your website', 'uncut') . '</label>
                        <input class="input" type="text" id="url" name="url" placeholder="' . esc_attr__('Your website link', 'uncut') . '" />
                    </div>
                </div></div></div>',
        )),
        'comment_field' =>
            '<div class="aaaa mb-40"><div class="col-lg-12">
                <div class="tp-postbox-cpr-input-group tp-postbox-cpr-input-comment">
                    <label class="tp-ff-jakarta fw-600 fs-18 ls-m-2 tp-text-common-black-3" for="comment">' . esc_html__('Your comment', 'uncut') . '</label>
                    <textarea class="input" id="comment" name="comment" placeholder="' . esc_attr__('Write your comment', 'uncut') . '" required="required" data-error="'.esc_attr__('Please, leave us a message.', 'uncut').'" rows="5"></textarea>
                </div>
            </div></div>',
        'submit_button' =>
            '<button type="submit" class="tp-btn-lg mb-15 tp-btn-gradient mb-20 tp-btn-switch-animation tp-round-10 fs-18 tp-text-common-white hover-text-white fw-700 d-inline-block text-center tp-ff-jakarta">
                <span class="d-flex align-items-center justify-content-center">
                    <span class="btn-text">' . esc_html__('Post your comment', 'uncut') . '</span>
                    <span class="btn-icon"><i class="ml-5 fa-sharp fa-regular fa-arrow-right"></i></span>
                    <span class="btn-icon"><i class="mr-5 fa-sharp fa-regular fa-arrow-right"></i></span>
                </span>
            </button>',
        'submit_field' => '<div class="d-flex align-items-center justify-content-between flex-wrap"><p class="tp-ff-jakarta fs-17 tp-text-grey-3 lh-26 ls-0 mb-20 mr-30">I’m okay with getting emails and having that activity tracked<br>
                              to improve my experience.</p>%1$s %2$s</div>',
        'comment_notes_before' => '',
        'comment_notes_after' => '',
    );
    ?>

    <?php if ( comments_open() ) : ?>
        <div class="tp-postbox-cpr-title text-center mb-55">
            <h2 class="tp-ff-jakarta fs-60 fs-sm-40 lh-1 ls-m-4 tp-text-common-black-3"><?php esc_html_e('Leave A Comment', 'uncut'); ?></h2>
        </div>
        <div class="tp-postbox-cpr-form-inner">
            <form action="<?php echo site_url('/wp-comments-post.php'); ?>" method="post">
                <div class="tp-postbox-cpr-postbox-form tp-bg-common-white tp-round-10">
                    <div class="row gx-0">
                        <?php comment_form($comment_args); ?>
                    </div>
                </div>
            </form>
        </div>
    <?php endif; ?>