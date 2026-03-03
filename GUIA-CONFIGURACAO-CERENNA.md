# GUIA DE CONFIGURAÇÃO — Tema Cerenna + Elementor Free

---

## PASSO 1: Ativar o Tema

1. Acesse **Aparência → Temas** no painel WordPress
2. O tema **Cerenna** deve aparecer na lista
3. Clique em **Ativar**
4. Se o tema não aparecer, verifique se a pasta `cerenna` está em `wp-content/themes/`

---

## PASSO 2: Instalar Plugins Essenciais

### Obrigatórios (instale primeiro)

| Plugin | Como instalar |
|--------|---------------|
| **WooCommerce** | Plugins → Adicionar Novo → Buscar "WooCommerce" → Instalar e Ativar |
| **Elementor** | Plugins → Adicionar Novo → Buscar "Elementor" → Instalar e Ativar |

### Recomendados

| Plugin | Função |
|--------|--------|
| **Brazilian Market on WooCommerce** | CPF, CNPJ, bairro nos formulários |
| **Starter Templates** (Starter Templates by Starter Templates) | Templates prontos para Elementor Free |
| **Rank Math SEO** | Meta tags, sitemap, SEO on-page |
| **WP Rocket** ou **LiteSpeed Cache** | Cache e performance |
| **ShortPixel** ou **Smush** | Otimização de imagens (WebP) |
| **WooCommerce Variation Swatches** | Swatch visual de cores/tamanhos |
| **CartBounty** | Recuperação de carrinho abandonado |
| **Complianz** | Banner de cookies (LGPD) |
| **UpdraftPlus** | Backup automático |

---

## PASSO 3: Configurar WooCommerce

### 3.1 Configuração Inicial
1. Acesse **WooCommerce → Configurações**
2. **Geral:**
   - País: Brasil
   - Moeda: Real brasileiro (R$)
   - Posição da moeda: Esquerda com espaço
3. **Produtos:**
   - Imagens: Catálogo 600×800, Single 900×1200
4. **Frete:**
   - Adicione zonas de frete (PAC, SEDEX, Frete Grátis acima de R$299)
5. **Pagamentos:**
   - Configure Mercado Pago, PagSeguro ou PIX

### 3.2 Criar Páginas do WooCommerce
O WooCommerce cria automaticamente: Loja, Carrinho, Checkout, Minha Conta.
Verifique em **WooCommerce → Configurações → Avançado → Configuração de página**.

### 3.3 Criar Categorias de Produto
1. **Produtos → Categorias**
2. Crie as categorias com imagem:
   - Vestidos
   - Blusas
   - Calças
   - Saias
   - Conjuntos
   - Acessórios

### 3.4 Cadastrar Produtos
1. **Produtos → Adicionar Novo**
2. Preencha: nome, preço, descrição curta, descrição longa
3. Adicione 4+ fotos (frente, costas, detalhe, modelo usando)
4. Configure variações (tamanho P/M/G/GG, cores)
5. Marque como "Destaque" os produtos que devem aparecer na home

---

## PASSO 4: Criar Páginas e Atribuir Templates

### 4.1 Páginas necessárias

Crie estas páginas em **Páginas → Adicionar Nova**:

| Página | Slug | Template |
|--------|------|----------|
| Home | `home` ou página inicial | (nenhum — usar front-page.php) |
| Sobre | `sobre` | Página Sobre |
| Política de Privacidade | `politica-de-privacidade` | Política de Privacidade |
| Termos e Condições | `termos-e-condicoes` | Termos e Condições |
| Política de Reembolso | `politica-de-reembolso` | Política de Reembolso |

### 4.2 Definir página inicial
1. **Configurações → Leitura**
2. "Sua página inicial exibe" → **Uma página estática**
3. Página inicial: selecione **Home**
4. Página de posts: selecione **Blog** (crie se necessário)

---

## PASSO 5: Configurar Menu

1. **Aparência → Menus**
2. Crie um menu chamado "Menu Principal"
3. Adicione os itens:
   ```
   Home
   Loja
   Sobre ▼
     ├─ Política de Privacidade
     ├─ Termos e Condições
     └─ Política de Reembolso
   ```
4. Marque **Menu Principal** como localização
5. Salve

---

## PASSO 6: Configurar Logo

1. **Aparência → Personalizar → Identidade do Site**
2. Faça upload do logotipo (recomendado: 240×80px, fundo transparente PNG)
3. Defina o título do site: **Cerenna**
4. Defina o tagline: **Moda Feminina Premium**

---

## PASSO 7: Editar Páginas com Elementor Free

### Como o tema funciona com Elementor:

- **front-page.php**: Se a página Home for editada com Elementor, renderiza o conteúdo do Elementor. Caso contrário, mostra o layout padrão (hero + produtos + depoimentos).
- **page.php**: Mesmo comportamento — detecta Elementor automaticamente.
- **page-sobre.php**: Idem.

### Templates disponíveis:

| Template | Uso |
|----------|-----|
| **Elementor Full Width** | Página com header/footer do tema + conteúdo full-width Elementor |
| **Elementor Canvas** | Página 100% Elementor (sem header/footer) |
| Templates de página específicos | Sobre, Políticas, Termos (conteúdo pré-definido) |

### Construindo a Home no Elementor:

1. Vá em **Páginas → Home → Editar com Elementor**
2. O template Elementor substitui o layout padrão automaticamente

**Seções recomendadas para criar no Elementor:**

#### Seção 1: Hero Banner
- Widget: **Image Box** ou **Section com background image**
- Imagem: Foto lifestyle da marca (1440×900px)
- Overlay: rgba(31,19,70,0.55)
- Título: "La Bella Cerenna" (Playfair Display, branco, 5rem)
- Subtítulo: "Versatilidade feminina" (Inter, lavanda, 1rem)
- Botão: "COMPRE JÁ" → link para /loja

**Cores para usar no Elementor:**
```
Primária:       #673DE6
Primária escura: #5025D1
Roxo escuro:    #2F1C6A
Navy:           #1F1346
Lavanda:        #D5DFFF
Rosa:           #FC5185
Amarelo:        #FFCD35
Cinza texto:    #727586
Branco:         #FFFFFF
```

**Fontes:**
```
Títulos:  Playfair Display, 700
Corpo:    Inter, 400
Botões:   Inter, 500, uppercase
```

#### Seção 2: Categorias
- Widget: **Image Box** (4 colunas)
- Cada card: imagem da categoria + nome + link

#### Seção 3: Produtos Novos
- Widget: **Shortcode**
- Código: `[recent_products limit="8" columns="4"]`

#### Seção 4: Faixa Promocional
- Section com background #673DE6
- Texto branco centralizado

#### Seção 5: Produtos em Promoção
- Widget: **Shortcode**
- Código: `[sale_products limit="4" columns="4"]`

#### Seção 6: Mais Vendidos
- Background: #EBE4FF
- Widget: **Shortcode**
- Código: `[best_selling_products limit="4" columns="4"]`

#### Seção 7: Sobre (teaser)
- 2 colunas: texto à esquerda + imagem à direita
- Botão: "Conheça nossa história" → link para /sobre

#### Seção 8: Depoimentos
- Widget: **Testimonial** ou **Icon Box** (3 colunas)
- Background: #F2F3F6

### Shortcodes WooCommerce úteis:
```
[products limit="8" columns="4"]                    → Produtos recentes
[products limit="4" columns="4" visibility="featured"] → Produtos destaque
[sale_products limit="4" columns="4"]               → Em promoção
[best_selling_products limit="4" columns="4"]       → Mais vendidos
[product_categories number="4" columns="4"]         → Categorias
[recent_products limit="8" columns="4"]             → Recém adicionados
```

---

## PASSO 8: Configurar WhatsApp

No arquivo `footer.php`, altere o número do WhatsApp:
```
https://wa.me/5548XXXXXXXXX
```
Substitua `5548XXXXXXXXX` pelo número real (55 + DDD + número).

---

## PASSO 9: Links Permanentes

1. **Configurações → Links permanentes**
2. Selecione: **Nome do post** (`/%postname%/`)
3. Salve

---

## PASSO 10: SEO (Rank Math)

1. Instale e ative o **Rank Math SEO**
2. Execute o assistente de configuração
3. Configure meta titles:
   - Home: `Cerenna | Moda Feminina Premium — Elegância e Estilo`
   - Loja: `Loja Cerenna — Todas as Peças | Moda Feminina Online`
4. Ative sitemap XML
5. Conecte com Google Search Console

---

## PASSO 11: Performance

1. **WP Rocket** ou **LiteSpeed Cache**: Ative cache de página
2. **ShortPixel**: Converta imagens para WebP
3. **Configurações → Mídia**: Defina tamanhos padrão
4. Teste no [PageSpeed Insights](https://pagespeed.web.dev/)

---

## CHECKLIST FINAL

- [ ] Tema Cerenna ativado
- [ ] WooCommerce configurado (moeda, frete, pagamento)
- [ ] Elementor instalado
- [ ] Logo configurado
- [ ] Menu principal criado
- [ ] Páginas criadas (Home, Sobre, Políticas, Termos)
- [ ] Página inicial definida em Configurações → Leitura
- [ ] Mínimo 10 produtos cadastrados
- [ ] Categorias com imagens
- [ ] WhatsApp com número real
- [ ] Links permanentes configurados
- [ ] SEO básico (Rank Math)
- [ ] Cache ativo
- [ ] Teste em mobile
- [ ] Teste do fluxo de compra completo
- [ ] Backup configurado

---

## ESTRUTURA DE ARQUIVOS DO TEMA

```
cerenna/
├── assets/
│   ├── css/
│   │   ├── main.css              ← CSS principal (cores, layout, componentes)
│   │   └── woocommerce.css       ← Overrides WooCommerce
│   ├── js/
│   │   └── main.js               ← Slider, mobile nav, busca, cart
│   └── img/                      ← (vazio — use Mídia do WP)
├── inc/
│   ├── setup.php                 ← Theme setup, image sizes, menus
│   ├── enqueue.php               ← CSS/JS enqueue
│   ├── nav-walker.php            ← Custom nav walker (dropdown)
│   ├── woocommerce.php           ← WC customizations
│   └── homepage-sections.php     ← Hero images, product sections, testimonials
├── woocommerce/
│   ├── archive-product.php       ← Loja / Categorias
│   └── single-product.php        ← Produto individual
├── style.css                     ← Theme metadata
├── functions.php                 ← Bootstrap
├── header.php                    ← Barra promo + header + nav + carrinho
├── footer.php                    ← Newsletter + footer + WhatsApp
├── front-page.php                ← Homepage (auto-detecta Elementor)
├── page.php                      ← Página genérica (auto-detecta Elementor)
├── index.php                     ← Blog fallback
├── woocommerce.php               ← WC pages (cart, checkout, account)
├── page-sobre.php                ← Template: Sobre
├── page-politica-de-privacidade.php
├── page-politica-de-reembolso.php
├── page-termos-e-condicoes.php
├── template-elementor-canvas.php      ← Elementor sem header/footer
└── template-elementor-full-width.php  ← Elementor com header/footer
```
