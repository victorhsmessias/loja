<?php
/**
 * Template: Index / Blog fallback
 *
 * @package Cerenna
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>

<div class="page-hero">
	<div class="container">
		<h1>Blog</h1>
	</div>
</div>

<div class="container">
	<div class="page-content" style="max-width:100%">
		<?php if ( have_posts() ) : ?>
		<div class="products-grid" style="padding:2rem 0">
			<?php while ( have_posts() ) : the_post(); ?>
			<article class="product-card">
				<?php if ( has_post_thumbnail() ) : ?>
				<a href="<?php the_permalink(); ?>" class="product-card__image-wrap">
					<?php the_post_thumbnail( 'cerenna-product', [ 'loading' => 'lazy' ] ); ?>
				</a>
				<?php endif; ?>
				<div class="product-card__body">
					<div class="product-card__category"><?php echo get_the_date(); ?></div>
					<h2 class="product-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<a href="<?php the_permalink(); ?>" class="product-card__btn">Leia mais</a>
				</div>
			</article>
			<?php endwhile; ?>
		</div>
		<?php the_posts_navigation(); ?>
		<?php else : ?>
		<p style="text-align:center;padding:3rem;color:var(--c-gray)">Nenhum conteúdo encontrado.</p>
		<?php endif; ?>
	</div>
</div>

<?php get_footer(); ?>
