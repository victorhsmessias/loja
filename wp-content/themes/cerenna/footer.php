<!-- ═══════ NEWSLETTER ═══════ -->
<section class="newsletter-section fade-in" aria-label="Newsletter">
	<div class="container">
		<div class="newsletter-inner">
			<h2 class="newsletter-title">Faça parte do nosso mundo</h2>
			<p class="newsletter-subtitle">Receba novidades, lançamentos e ofertas exclusivas direto no seu e-mail.</p>
			<form class="newsletter-form" action="#" method="post">
				<input type="email" name="email" placeholder="Seu melhor e-mail" required class="newsletter-form__input">
				<button type="submit" class="btn btn-white newsletter-form__btn">Inscrever-se</button>
			</form>
		</div>
	</div>
</section>

<!-- ═══════ FOOTER ═══════ -->
<footer class="site-footer" role="contentinfo">
	<div class="container">
		<div class="footer-inner">

			<!-- Coluna 1: Marca + Contato -->
			<div class="footer-col footer-col--brand">
				<p class="footer-brand">Cerenna</p>
				<p class="footer-tagline">Moda Feminina Versátil</p>

				<div class="footer-contact">
					<p>
						📧 <a href="mailto:cerenna2k24@gmail.com">cerenna2k24@gmail.com</a><br>
						📍 Rua Jose Fenali 510, Criciúma – SC<br>
						🕐 Segunda à sexta, 8h às 17h<br>
						CNPJ: 51.635.404/0001-92
					</p>
				</div>

				<div class="footer-social">
					<a href="https://www.instagram.com/cerennaoficial" target="_blank" rel="noopener noreferrer" class="social-link" aria-label="Instagram">
						<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
							<rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>
						</svg>
						Instagram
					</a>
					<a href="https://tiktok.com/@cerenna" target="_blank" rel="noopener noreferrer" class="social-link" aria-label="TikTok">
						<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
							<path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.5 2.89 2.89 0 01-2.89-2.89 2.89 2.89 0 012.89-2.89c.28 0 .54.04.79.1V9.01a6.34 6.34 0 00-.79-.05 6.34 6.34 0 00-6.34 6.34 6.34 6.34 0 006.34 6.34 6.34 6.34 0 006.33-6.34V8.69a8.18 8.18 0 004.78 1.52V6.76a4.85 4.85 0 01-1.01-.07z"/>
						</svg>
						TikTok
					</a>
				</div>
			</div>

			<!-- Coluna 2: Navegação -->
			<div class="footer-col">
				<h3 class="footer-heading">Navegação</h3>
				<ul class="footer-links">
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
					<li><a href="<?php echo class_exists( 'WooCommerce' ) ? esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ) : esc_url( home_url( '/loja' ) ); ?>">Loja</a></li>
					<li><a href="<?php echo esc_url( home_url( '/sobre' ) ); ?>">Sobre</a></li>
					<?php if ( class_exists( 'WooCommerce' ) ) : ?>
					<li><a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>">Minha Conta</a></li>
					<?php endif; ?>
				</ul>
			</div>

			<!-- Coluna 3: Informações -->
			<div class="footer-col">
				<h3 class="footer-heading">Informações</h3>
				<ul class="footer-links">
					<li><a href="<?php echo esc_url( home_url( '/politica-de-privacidade' ) ); ?>">Política de Privacidade</a></li>
					<li><a href="<?php echo esc_url( home_url( '/termos-e-condicoes' ) ); ?>">Termos e Condições</a></li>
					<li><a href="<?php echo esc_url( home_url( '/politica-de-reembolso' ) ); ?>">Política de Reembolso</a></li>
					<?php if ( class_exists( 'WooCommerce' ) ) : ?>
					<li><a href="<?php echo esc_url( wc_get_account_endpoint_url( 'orders' ) ); ?>">Meus Pedidos</a></li>
					<?php endif; ?>
				</ul>
			</div>

			<!-- Coluna 4: Pagamento -->
			<div class="footer-col">
				<h3 class="footer-heading">Formas de Pagamento</h3>
				<div class="footer-payment">
					<span class="payment-badge">PIX</span>
					<span class="payment-badge">Visa</span>
					<span class="payment-badge">Master</span>
					<span class="payment-badge">Elo</span>
					<span class="payment-badge">Boleto</span>
				</div>
				<h3 class="footer-heading" style="margin-top:1.5rem">Envio</h3>
				<div class="footer-payment">
					<span class="payment-badge">Correios</span>
					<span class="payment-badge">PAC</span>
					<span class="payment-badge">SEDEX</span>
				</div>
			</div>

		</div>

		<!-- Rodapé inferior -->
		<div class="footer-bottom">
			<p>&copy; <?php echo esc_html( date( 'Y' ) ); ?> Cerenna. Todos os direitos reservados.</p>
			<p>Slow Fashion · Produção Limitada · Criciúma – SC</p>
		</div>

	</div>
</footer>

<!-- ═══════ WHATSAPP FLOAT ═══════ -->
<a href="https://wa.me/5548999999999?text=Ol%C3%A1!%20Gostaria%20de%20saber%20mais%20sobre%20os%20produtos%20da%20Cerenna."
   class="whatsapp-float"
   target="_blank"
   rel="noopener noreferrer"
   aria-label="Falar no WhatsApp">
	<svg viewBox="0 0 24 24">
		<path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
		<path d="M12 0C5.373 0 0 5.373 0 12c0 2.126.553 4.126 1.522 5.862L0 24l6.337-1.499A11.957 11.957 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.818a9.818 9.818 0 01-5.007-1.376l-.36-.213-3.726.881.937-3.631-.234-.373A9.818 9.818 0 112 12a9.818 9.818 0 0110 9.818z"/>
	</svg>
</a>

<?php wp_footer(); ?>
</body>
</html>
