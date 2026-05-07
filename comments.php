<?php
/**
 * Glitch Tech — Comments Template
 * Styled comments section and form.
 *
 * @package GlitchTech
 */

if ( post_password_required() ) return;
?>

<div id="comments" style="margin-top:64px;padding-top:48px;border-top:1px solid var(--gt-border)">

    <?php if ( have_comments() ) : ?>

        <h3 style="font-family:'Syne',sans-serif;font-size:24px;font-weight:600;margin-bottom:32px">
            <?php
            printf(
                esc_html( _nx( '%s Comment', '%s Comments', get_comments_number(), 'comments title', 'glitch-tech' ) ),
                number_format_i18n( get_comments_number() )
            );
            ?>
        </h3>

        <ol style="list-style:none">
            <?php
            wp_list_comments( [
                'style'      => 'ol',
                'short_ping' => true,
                'avatar_size'=> 48,
                'callback'   => 'gt_comment_callback',
            ] );
            ?>
        </ol>

        <?php the_comments_pagination( [
            'prev_text' => '←',
            'next_text' => '→',
        ] ); ?>

    <?php endif; ?>

    <?php
    comment_form( [
        'title_reply'         => '<h3 style="font-family:\'Syne\',sans-serif;font-size:22px;margin-bottom:24px">' . esc_html__( 'Leave a Comment', 'glitch-tech' ) . '</h3>',
        'comment_field'       => '<div class="gt-form-group"><label class="gt-form-label" for="comment">' . esc_html__( 'Comment *', 'glitch-tech' ) . '</label><textarea id="comment" name="comment" class="gt-form-input" rows="5" required></textarea></div>',
        'fields'              => [
            'author' => '<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px"><div class="gt-form-group"><label class="gt-form-label" for="author">' . esc_html__( 'Name *', 'glitch-tech' ) . '</label><input id="author" name="author" type="text" class="gt-form-input" required></div>',
            'email'  => '<div class="gt-form-group"><label class="gt-form-label" for="email">' . esc_html__( 'Email *', 'glitch-tech' ) . '</label><input id="email" name="email" type="email" class="gt-form-input" required></div></div>',
        ],
        'submit_button'       => '<button type="submit" class="gt-btn gt-btn-primary gt-magnetic">%4$s</button>',
        'submit_field'        => '<div style="margin-top:8px">%1$s %2$s</div>',
        'label_submit'        => __( 'Post Comment →', 'glitch-tech' ),
        'class_submit'        => 'gt-btn gt-btn-primary',
    ] );
    ?>

</div>

<?php
function gt_comment_callback( $comment, $args, $depth ) {
    echo '<li id="comment-' . esc_attr( get_comment_ID() ) . '" style="margin-bottom:32px;padding:24px;background:var(--gt-card);border:1px solid var(--gt-border);border-radius:8px">';
    echo '<div style="display:flex;gap:16px;align-items:flex-start;margin-bottom:16px">';
    echo get_avatar( $comment, 48, '', '', [ 'style' => 'border-radius:8px;flex-shrink:0' ] );
    echo '<div>';
    echo '<div style="font-family:\'Syne\',sans-serif;font-size:15px;font-weight:600">' . esc_html( get_comment_author() ) . '</div>';
    echo '<div style="font-family:\'JetBrains Mono\',monospace;font-size:11px;color:var(--gt-gray-400);letter-spacing:1px;margin-top:2px">' . esc_html( get_comment_date() ) . '</div>';
    echo '</div></div>';
    if ( '0' === $comment->comment_approved ) {
        echo '<p style="color:var(--gt-gray-400);font-style:italic;font-size:13px">' . esc_html__( 'Your comment is awaiting moderation.', 'glitch-tech' ) . '</p>';
    }
    comment_text();
    echo '</li>';
}
