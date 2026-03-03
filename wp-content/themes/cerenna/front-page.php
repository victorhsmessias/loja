<?php
/**
 * Template: Homepage
 *
 * Se a página usar Elementor, o conteúdo do Elementor é renderizado.
 * Caso contrário, renderiza o layout padrão com hero + seções dinâmicas.
 *
 * @package Cerenna
 */

defined( 'ABSPATH' ) || exit;
get_header();

// Se a página foi editada com Elementor, usar o conteúdo do Elementor
$is_elementor = defined( 'ELEMENTOR_VERSION' ) && \Elementor\Plugin::$instance->documents->get( get_the_ID() )
	? \Elementor\Plugin::$instance->documents->get( get_the_ID() )->is_built_with_elementor()
	: false;

if ( $is_elementor ) :
	while ( have_posts() ) : the_post();
		the_content();
	endwhile;
else :
	// Layout padrão (sem Elementor)
	$hero_images = cerenna_get_hero_images();
	$categories  = cerenna_get_product_categories( 4 );
	$testimonials = cerenna_get_testimonials();
?>

<!-- ═══════ HERO SLIDER ═══════ -->
<section class="hero" id="hero" aria-label="Destaque principal">
	<div class="hero-slider" aria-hidden="true">
		<?php foreach ( $hero_images as $i => $img ) : ?>
		<div class="hero-slide <?php echo $i === 0 ? 'active' : ''; ?>">
			<img
				src="<?php echo esc_url( $img['url'] ); ?>"
				alt="<?php echo esc_attr( $img['alt'] ); ?>"
				loading="<?php echo $i === 0 ? 'eager' : 'lazy'; ?>"
				fetchpriority="<?php echo $i === 0 ? 'high' : 'low'; ?>"
			>
		</div>
		<?php endforeach; ?>
	</div>

	<div class="hero-content">
		<p class="hero-pretitle">Moda Feminina Versátil</p>
		<h1 class="hero-title">La Bella<br>Cerenna</h1>
		<p class="hero-subtitle">Versatilidade feminina</p>
		<a href="<?php echo class_exists( 'WooCommerce' ) ? esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ) : esc_url( home_url( '/loja' ) ); ?>"
		   class="btn btn-white btn-lg">
			Compre já
		</a>
	</div>

	<?php if ( count( $hero_images ) > 1 ) : ?>
	<div class="hero-dots" role="tablist" aria-label="Slides">
		<?php foreach ( $hero_images as $i => $img ) : ?>
		<button class="hero-dot <?php echo $i === 0 ? 'active' : ''; ?>"
				role="tab"
				aria-selected="<?php echo $i === 0 ? 'true' : 'false'; ?>"
				aria-label="Slide <?php echo $i + 1; ?>"
				data-target="<?php echo $i; ?>">
		</button>
		<?php endforeach; ?>
	</div>
	<?php endif; ?>
</section>

<!-- ═══════ CATEGORIAS ═══════ -->
<?php if ( ! empty( $categories ) ) : ?>
<section class="section fade-in" aria-label="Categorias">
	<div class="container">
		<div class="section-header">
			<h2 class="section-title">Encontre seu estilo</h2>
			<p class="section-subtitle">Navegue por categorias</p>
		</div>
		<div class="categories-grid">
			<?php foreach ( $categories as $cat ) : ?>
			<a href="<?php echo esc_url( $cat['url'] ); ?>" class="category-card">
				<?php if ( $cat['image'] ) : ?>
				<img src="<?php echo esc_url( $cat['image'] ); ?>" alt="<?php echo esc_attr( $cat['name'] ); ?>" loading="lazy">
				<?php else : ?>
				<div style="background:var(--c-primary-light);width:100%;height:100%"></div>
				<?php endif; ?>
				<div class="category-card__overlay">
					<span class="category-card__name"><?php echo esc_html( $cat['name'] ); ?></span>
				</div>
			</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<!-- ═══════ NOVIDADES ═══════ -->
<?php if ( class_exists( 'WooCommerce' ) ) : ?>
<section class="section section--gray fade-in" aria-label="Novidades">
	<div class="container">
		<div class="section-header">
			<h2 class="section-title">Acabou de chegar</h2>
			<p class="section-subtitle">Peças exclusivas da nova temporada</p>
		</div>
		<?php cerenna_product_section( 'recent', 8, 4 ); ?>
		<div class="text-center mt-lg">
			<a href="<?php echo esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ); ?>" class="btn btn-outline">Ver todos os produtos</a>
		</div>
	</div>
</section>

<!-- ═══════ FAIXA PROMOCIONAL ═══════ -->
<div class="promo-strip">
	<div class="container">
		<p>🔥 <strong>Até 40% OFF</strong> em peças selecionadas — Use o cupom <strong>AVISTA10</strong> para 10% extra à vista</p>
	</div>
</div>

<!-- ═══════ PROMOÇÕES ═══════ -->
<section class="section fade-in" aria-label="Promoções">
	<div class="container">
		<div class="section-header">
			<h2 class="section-title">Ofertas imperdíveis</h2>
			<p class="section-subtitle">Peças com descontos especiais por tempo limitado</p>
		</div>
		<?php cerenna_product_section( 'on_sale', 4, 4 ); ?>
	</div>
</section>

<!-- ═══════ MAIS VENDIDOS ═══════ -->
<section class="section section--light-purple fade-in" aria-label="Mais vendidos">
	<div class="container">
		<div class="section-header">
			<h2 class="section-title">As mais desejadas</h2>
			<p class="section-subtitle">O que nossas clientes mais amam</p>
		</div>
		<?php cerenna_product_section( 'best_selling', 4, 4 ); ?>
	</div>
</section>
<?php endif; ?>

<!-- ═══════ SOBRE (TEASER) ═══════ -->
<section class="section fade-in" aria-label="Sobre a marca">
	<div class="container">
		<div class="about-split">
			<div class="about-text">
				<h2>A Cerenna</h2>
				<p>Nasceu do desejo de criar moda feminina que une elegância, conforto e personalidade. Cada peça é desenvolvida com atenção a cada detalhe — do tecido ao caimento perfeito.</p>
				<p>Trabalhamos com <strong>Slow Fashion</strong>, produção limitada e criações exclusivas. Feita para mulheres que querem ser elas mesmas, com autenticidade e leveza.</p>
				<a href="<?php echo esc_url( home_url( '/sobre' ) ); ?>" class="btn btn-outline">Conheça nossa história</a>
			</div>
			<div class="about-image">
				<img src="https://images.unsplash.com/photo-1483985988355-763728e1935b?w=600&h=500&fit=crop" alt="Cerenna — Nossa história" loading="lazy">
			</div>
		</div>
	</div>
</section>

<!-- ═══════ DEPOIMENTOS ═══════ -->
<?php if ( ! empty( $testimonials ) ) : ?>
<section class="section section--gray fade-in" aria-label="Depoimentos">
	<div class="container">
		<div class="section-header">
			<h2 class="section-title">O que nossas clientes dizem</h2>
			<p class="section-subtitle">Mais de 5.000 mulheres já vestem Cerenna</p>
		</div>
		<div class="testimonials-grid">
			<?php foreach ( $testimonials as $t ) : ?>
			<div class="testimonial-card">
				<div class="testimonial-card__stars">
					<?php echo str_repeat( '★', $t['stars'] ); ?>
				</div>
				<p class="testimonial-card__text">"<?php echo esc_html( $t['text'] ); ?>"</p>
				<p class="testimonial-card__author"><?php echo esc_html( $t['name'] ); ?></p>
				<p class="testimonial-card__city"><?php echo esc_html( $t['city'] ); ?></p>
			</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php endif; // end !$is_elementor ?>

<?php get_footer(); ?>
