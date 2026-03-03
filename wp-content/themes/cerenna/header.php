<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- ═══════ BARRA DE PROMOÇÃO ═══════ -->
<div class="promo-bar" role="banner" aria-label="Promoção">
	<div class="container">
		<p class="promo-bar__text">
			<span>🚚 <strong>Frete grátis</strong> acima de R$299</span>
			<span class="promo-bar__sep">|</span>
			<span>💳 <strong>10% OFF à vista</strong> com cupom <strong>AVISTA10</strong></span>
			<span class="promo-bar__sep">|</span>
			<span>🔄 Troca fácil em até <strong>30 dias</strong></span>
		</p>
	</div>
</div>

<!-- ═══════ HEADER ═══════ -->
<header class="site-header" id="site-header" role="banner">
	<div class="container header-inner">

		<!-- Logo -->
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo" rel="home">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<span class="site-logo__text"><?php bloginfo( 'name' ); ?></span>
			<?php endif; ?>
		</a>

		<!-- Navegação -->
		<nav class="primary-nav" id="primary-nav" role="navigation" aria-label="<?php esc_attr_e( 'Menu principal', 'cerenna' ); ?>">
			<?php
			wp_nav_menu( [
				'theme_location' => 'primary',
				'menu_class'     => 'primary-nav__list',
				'container'      => false,
				'walker'         => new Cerenna_Nav_Walker(),
				'fallback_cb'    => function () {
					$shop_url = function_exists( 'wc_get_page_id' )
						? esc_url( get_permalink( wc_get_page_id( 'shop' ) ) )
						: esc_url( home_url( '/loja' ) );
					echo '<ul class="primary-nav__list">';
					echo '<li class="primary-nav__item"><a href="' . esc_url( home_url( '/' ) ) . '" class="primary-nav__link">Home</a></li>';
					echo '<li class="primary-nav__item"><a href="' . $shop_url . '" class="primary-nav__link">Loja</a></li>';
					echo '<li class="primary-nav__item primary-nav__item--has-dropdown">';
					echo '<a href="' . esc_url( home_url( '/sobre' ) ) . '" class="primary-nav__link">Sobre</a>';
					echo '<ul class="primary-nav__submenu">';
					echo '<li><a href="' . esc_url( home_url( '/politica-de-privacidade' ) ) . '">Política de Privacidade</a></li>';
					echo '<li><a href="' . esc_url( home_url( '/termos-e-condicoes' ) ) . '">Termos e Condições</a></li>';
					echo '<li><a href="' . esc_url( home_url( '/politica-de-reembolso' ) ) . '">Política de Reembolso</a></li>';
					echo '</ul>';
					echo '</li>';
					echo '</ul>';
				},
			] );
			?>
		</nav>

		<!-- Ações do header -->
		<div class="header-actions">

			<!-- Busca -->
			<button class="header-action-btn header-search-toggle" id="search-toggle" aria-label="Buscar">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
					<circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
				</svg>
			</button>

			<!-- Minha Conta -->
			<?php if ( class_exists( 'WooCommerce' ) ) : ?>
			<a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" class="header-action-btn" aria-label="Minha Conta">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
					<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
				</svg>
			</a>

			<!-- Carrinho -->
			<a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="header-action-btn header-cart" aria-label="Carrinho">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
					<path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/>
				</svg>
				<span class="cart-count" data-count="<?php echo esc_attr( WC()->cart ? WC()->cart->get_cart_contents_count() : 0 ); ?>">
					<?php echo WC()->cart ? WC()->cart->get_cart_contents_count() : 0; ?>
				</span>
			</a>
			<?php endif; ?>

			<!-- Hamburger mobile -->
			<button class="nav-toggle" id="nav-toggle" aria-controls="primary-nav" aria-expanded="false" aria-label="Menu">
				<span></span><span></span><span></span>
			</button>

		</div>

	</div>
</header>

<!-- Barra de busca expansível -->
<div class="search-overlay" id="search-overlay" aria-hidden="true">
	<div class="container">
		<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="search-form">
			<input type="search" name="s" placeholder="Buscar produtos..." class="search-form__input" autocomplete="off">
			<?php if ( class_exists( 'WooCommerce' ) ) : ?>
			<input type="hidden" name="post_type" value="product">
			<?php endif; ?>
			<button type="submit" class="search-form__btn" aria-label="Buscar">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
					<circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
				</svg>
			</button>
		</form>
	</div>
</div>

<!-- Overlay mobile nav -->
<div class="nav-overlay" id="nav-overlay" aria-hidden="true"></div>
