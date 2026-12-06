<?php
/**
 * Title: Section — more from the blog
 * Slug: brightwell/section-related-posts
 * Categories: brightwell-page
 * Description: Three more posts, never including the one being read. Hides itself when there is nothing else to show.
 * Inserter: true
 *
 * @package Brightwell
 */

/*
 * This is a pattern rather than a core query loop because a query loop cannot
 * exclude the post you are currently reading — it would offer the reader a
 * link back to the page they are already on. It also prefers posts in the same
 * category, which a query loop in a template cannot do either.
 */
$bw_current = get_queried_object_id();
$bw_cats    = wp_get_post_categories( $bw_current );

$bw_args = array(
	'post_type'           => 'post',
	'posts_per_page'      => 3,
	'post__not_in'        => array( $bw_current ),
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
);

$bw_posts = array();
if ( $bw_cats ) {
	$bw_posts = get_posts( array_merge( $bw_args, array( 'category__in' => $bw_cats ) ) );
}

// Fall back to the most recent posts if the category has nothing else in it.
if ( count( $bw_posts ) < 3 ) {
	$bw_seen  = wp_list_pluck( $bw_posts, 'ID' );
	$bw_more  = get_posts( array_merge( $bw_args, array(
		'post__not_in'   => array_merge( array( $bw_current ), $bw_seen ),
		'posts_per_page' => 3 - count( $bw_posts ),
	) ) );
	$bw_posts = array_merge( $bw_posts, $bw_more );
}

// Nothing else to read yet. Show nothing rather than an empty heading.
if ( ! $bw_posts ) {
	return;
}
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xxl","bottom":"var:preset|spacing|xxl"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--xxl);padding-bottom:var(--wp--preset--spacing--xxl)">

	<!-- wp:heading {"level":2,"fontSize":"heading-lg"} -->
	<h2 class="wp-block-heading has-heading-lg-font-size">More cleaning tips</h2>
	<!-- /wp:heading -->

	<!-- wp:html -->
	<div class="bw-cardgrid bw-cardgrid--3 bw-relatedgrid">
		<?php foreach ( $bw_posts as $bw_post ) : ?>
			<article class="bw-relatedcard">
				<a class="bw-relatedcard__link" href="<?php echo esc_url( get_permalink( $bw_post ) ); ?>">
					<?php if ( has_post_thumbnail( $bw_post ) ) : ?>
						<?php
						echo get_the_post_thumbnail(
							$bw_post,
							'medium_large',
							array(
								'class'    => 'bw-relatedcard__image',
								'loading'  => 'lazy',
								'decoding' => 'async',
							)
						);
						?>
					<?php endif; ?>
					<p class="bw-relatedcard__date"><?php echo esc_html( get_the_date( 'j F Y', $bw_post ) ); ?></p>
					<h3 class="bw-relatedcard__title"><?php echo esc_html( get_the_title( $bw_post ) ); ?></h3>
				</a>
				<p class="bw-relatedcard__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt( $bw_post ), 22 ) ); ?></p>
			</article>
		<?php endforeach; ?>
	</div>
	<!-- /wp:html -->

</div>
<!-- /wp:group -->
