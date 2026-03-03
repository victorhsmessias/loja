<?php
/**
 * Template: Sobre / About
 * Template Name: Página Sobre
 *
 * @package Cerenna
 */

defined( 'ABSPATH' ) || exit;
get_header();

// Se editada com Elementor, renderiza conteúdo do Elementor
$is_elementor = defined( 'ELEMENTOR_VERSION' ) && \Elementor\Plugin::$instance->documents->get( get_the_ID() )
	? \Elementor\Plugin::$instance->documents->get( get_the_ID() )->is_built_with_elementor()
	: false;

if ( $is_elementor ) :
	while ( have_posts() ) : the_post();
		the_content();
	endwhile;
else :
?>

<!-- Hero -->
<section class="hero" style="height:60vh;min-height:400px" aria-label="Sobre a Cerenna">
	<div class="hero-slider" aria-hidden="true">
		<div class="hero-slide active">
			<img src="https://images.unsplash.com/photo-1558618666-fcd25c85f82e?w=1440&h=900&fit=crop"
			     alt="Cerenna — Nossa história" loading="eager" fetchpriority="high">
		</div>
	</div>
	<div class="hero-content">
		<p class="hero-pretitle">Nossa História</p>
		<h1 class="hero-title">Bem-vinda<br>à Cerenna</h1>
		<p class="hero-subtitle">O essencial bem feito, todos os dias.</p>
	</div>
</section>

<!-- Nossa Essência -->
<section class="section" aria-label="Nossa essência">
	<div class="container">
		<div class="about-split">
			<div class="about-text">
				<h2>Nossa essência</h2>
				<p>Criada por <strong>Cristina e Jhonatan</strong>, a Cerenna nasceu de um sonho pessoal. Com paixão por moda e incentivo de pessoas especiais, decidimos criar algo que refletisse nossos valores.</p>
				<p>Trabalhamos com moda <strong>Slow Fashion</strong>, produção limitada e criações exclusivas, desenvolvidas com cuidado em cada detalhe. A Cerenna é feita de histórias, processos e escolhas conscientes.</p>
				<p>Acima de tudo, é feita para <strong>mulheres que querem ser elas mesmas</strong>, com autenticidade, presença e leveza.</p>
			</div>
			<div class="about-image">
				<img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=600&h=500&fit=crop"
				     alt="Cerenna — Essência" loading="lazy">
			</div>
		</div>
	</div>
</section>

<!-- Nossos Valores -->
<section class="section section--light-purple" aria-label="Nossos valores">
	<div class="container">
		<div class="section-header">
			<h2 class="section-title">Nossos valores</h2>
			<p class="section-subtitle">O que nos move todos os dias</p>
		</div>
		<div class="testimonials-grid">
			<div class="testimonial-card">
				<div class="testimonial-card__stars">✨</div>
				<p class="testimonial-card__text" style="font-style:normal"><strong>Elegância acessível</strong><br>Qualidade premium a preços justos. Moda sofisticada não precisa ser inacessível.</p>
			</div>
			<div class="testimonial-card">
				<div class="testimonial-card__stars">🌿</div>
				<p class="testimonial-card__text" style="font-style:normal"><strong>Sustentabilidade consciente</strong><br>Produção limitada, respeito ao planeta e atenção a cada etapa do processo.</p>
			</div>
			<div class="testimonial-card">
				<div class="testimonial-card__stars">💜</div>
				<p class="testimonial-card__text" style="font-style:normal"><strong>Feminilidade moderna</strong><br>Peças que acompanham a mulher real, em todas as suas versões e momentos.</p>
			</div>
		</div>
	</div>
</section>

<!-- CTA -->
<section class="section" style="text-align:center">
	<div class="container">
		<h2 style="margin-bottom:1rem">Conheça nossa coleção</h2>
		<p class="section-subtitle" style="margin-bottom:2rem">Peças exclusivas para o seu estilo e personalidade.</p>
		<a href="<?php echo class_exists( 'WooCommerce' ) ? esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ) : esc_url( home_url( '/loja' ) ); ?>"
		   class="btn btn-primary btn-lg">
			Ver Produtos
		</a>
	</div>
</section>

<?php endif; ?>

<?php get_footer(); ?>
