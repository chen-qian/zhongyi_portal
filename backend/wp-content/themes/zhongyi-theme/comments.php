 <?php
 /**
  * Comments template
  *
  * @package Zhongyi_Theme
  */

 if ( post_password_required() ) {
   return;
 }
 ?>

 <div id="comments" class="comments-area mt-12 pt-8 border-t border-gray-100">
   <?php if ( have_comments() ) : ?>
     <h3 class="text-xl font-bold text-neutral-900 mb-6">
       <?php
       $comment_count = get_comments_number();
       printf(
         esc_html( _nx( '%s Comment', '%s Comments', $comment_count, 'comments title', 'zhongyi' ) ),
         number_format_i18n( $comment_count )
       );
       ?>
     </h3>

     <ul class="list-none p-0 m-0 space-y-6">
       <?php
       wp_list_comments( array(
         'style'       => 'ul',
         'short_ping'  => true,
         'avatar_size' => 60,
         'callback'    => function ( $comment, $args, $depth ) {
           ?>
           <li <?php comment_class( 'border-b border-gray-100 pb-6' ); ?> id="comment-<?php comment_ID(); ?>">
             <div class="flex items-start gap-4">
               <div class="flex-shrink-0"><?php echo get_avatar( $comment, 48, '', '', array( 'class' => 'rounded-full' ) ); ?></div>
               <div>
                 <div class="flex items-center gap-2 mb-1">
                   <span class="font-semibold text-neutral-900"><?php comment_author_link(); ?></span>
                   <span class="text-xs text-gray-400"><?php echo get_comment_date(); ?></span>
                 </div>
                 <?php if ( $comment->comment_approved == '0' ) : ?>
                   <p class="text-sm text-gray-500 italic"><?php esc_html_e( 'Your comment is awaiting moderation.', 'zhongyi' ); ?></p>
                 <?php endif; ?>
                 <div class="text-sm text-gray-600"><?php comment_text(); ?></div>
                 <div class="mt-2">
                   <?php comment_reply_link( array_merge( $args, array(
                     'depth'     => $depth,
                     'max_depth' => $args['max_depth'],
                     'before'    => '<span class="text-sm text-primary hover:text-primary-dark">',
                     'after'     => '</span>',
                   ) ) ); ?>
                 </div>
               </div>
             </div>
           </li>
           <?php
         },
       ) );
       ?>
     </ul>

     <?php if ( get_comment_pages_count() > 1 && get_option( 'page_comments' ) ) : ?>
       <nav class="mt-8 flex justify-center gap-2">
         <div class="text-sm"><?php paginate_comments_links(); ?></div>
       </nav>
     <?php endif; ?>

   <?php endif; ?>

   <?php if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) : ?>
     <p class="text-gray-500 text-sm"><?php esc_html_e( 'Comments are closed.', 'zhongyi' ); ?></p>
   <?php endif; ?>

   <?php
   comment_form( array(
     'title_reply_before' => '<h3 id="reply-title" class="text-xl font-bold text-neutral-900 mb-6">',
     'title_reply_after'  => '</h3>',
     'class_submit'       => 'btn-primary',
     'submit_button'      => '<button name="%1$s" type="submit" id="%2$s" class="%3$s">%4$s</button>',
     'comment_field'      => '<textarea id="comment" name="comment" rows="4" class="form-input" placeholder="Write your comment..." required></textarea>',
   ) );
   ?>
 </div>
