# PLANO COMPLETO — SITE CERENNA | WordPress + WooCommerce

> Guia profissional para construção de loja de moda feminina premium
> Referência: cerennaoficial.com.br | Estilo: Sofisticado, elegante e moderno

---

## 1️⃣ ESTRUTURA DO SITE — PÁGINAS E FUNÇÕES

### 1.1 Home (Página Inicial)
**Função:** Primeira impressão da marca. Deve comunicar posicionamento, estilo e direcionar para compra em até 3 segundos.

**Seções (em ordem):**
1. Barra de benefícios (frete grátis, desconto à vista, troca fácil)
2. Hero Banner principal com CTA
3. Categorias em destaque (cards visuais)
4. Coleção em destaque / Nova Coleção
5. Produtos em promoção (grid)
6. Best Sellers / Mais Vendidos
7. Banner intermediário (lookbook/campanha)
8. Depoimentos de clientes
9. Feed Instagram
10. Newsletter
11. Footer completo

**Contribuição para conversão:** Reduz fricção, gera desejo e confiança imediata. O visitante vê produto, prova social e oferta na mesma página.

---

### 1.2 Loja (Catálogo)
**Função:** Exibir todos os produtos com filtros intuitivos.

**Elementos:**
- Filtros laterais: categoria, tamanho, cor, preço, ordenação
- Grid de produtos (3 colunas desktop, 2 mobile)
- Efeito hover com segunda imagem do produto
- Badge de "Novo", "Promoção", "Esgotado"
- Paginação ou scroll infinito

**Contribuição:** Facilita a navegação e reduz o tempo até a decisão de compra.

---

### 1.3 Página de Produto Individual
**Função:** Convencer o visitante a adicionar ao carrinho.

**Estrutura detalhada na Seção 3.**

---

### 1.4 Coleções
**Função:** Agrupar produtos por temporada, estilo ou campanha.

**Elementos:**
- Banner da coleção com imagem lifestyle
- Texto descritivo da proposta da coleção
- Grid de produtos filtrados
- CTA "Ver toda a coleção"

**Contribuição:** Cria narrativa de marca e facilita cross-sell temático.

---

### 1.5 Sobre a Marca
**Função:** Criar conexão emocional com a cliente.

**Elementos:**
- História da marca
- Valores (elegância, qualidade, empoderamento)
- Fotos do bastidor/equipe
- Missão e visão

**Contribuição:** Gera confiança, diferencia da concorrência e humaniza a marca.

---

### 1.6 Política de Trocas e Devoluções
**Função:** Reduzir objeções de compra.

**Conteúdo:**
- Prazo para troca (7-30 dias)
- Condições do produto para troca
- Processo passo a passo
- Quem paga o frete de devolução
- Prazo de reembolso

**Contribuição:** Clientes compram com mais segurança sabendo que podem trocar.

---

### 1.7 Contato
**Função:** Canal direto com a marca.

**Elementos:**
- Formulário de contato
- WhatsApp com link direto
- E-mail
- Endereço físico (se aplicável)
- Horário de atendimento
- Mapa embarcado (opcional)

---

### 1.8 Política de Privacidade
**Função:** Conformidade com LGPD. Obrigatória por lei.

---

### 1.9 Termos de Uso
**Função:** Definir regras de uso do site e condições de compra.

---

## 2️⃣ LAYOUT E DESIGN

### 2.1 Paleta de Cores

Baseada no site de referência (tom roxo/púrpura sofisticado):

| Função | Cor | Hex |
|--------|-----|-----|
| **Primária** | Roxo profundo | `#673DE6` |
| **Primária escura** | Roxo escuro | `#5025D1` |
| **Primária suave** | Lilás suave | `#8C85FF` |
| **Fundo escuro** | Navy profundo | `#1F1346` |
| **Fundo seções** | Navy médio | `#2F1C6A` |
| **Texto principal** | Cinza escuro | `#2D2D2D` |
| **Texto secundário** | Cinza médio | `#727586` |
| **Fundo claro** | Branco | `#FFFFFF` |
| **Bordas** | Cinza claro | `#DADCE0` |
| **Destaque/CTA** | Branco sobre roxo | `#FFFFFF` em `#673DE6` |

**Regra geral:** Fundo branco para áreas de produto, fundos escuros (navy/roxo) para seções de destaque e hero. Contraste alto para CTAs.

---

### 2.2 Tipografia

| Uso | Fonte | Peso | Tamanho |
|-----|-------|------|---------|
| **Títulos (H1)** | Playfair Display | Bold (700) | 48-56px desktop / 32-36px mobile |
| **Subtítulos (H2-H3)** | Playfair Display | SemiBold (600) | 32-40px / 24-28px |
| **Corpo de texto** | Inter ou Poppins | Regular (400) | 16px / 14px |
| **Botões/CTA** | Inter ou Poppins | SemiBold (600) | 14-16px, uppercase, letter-spacing: 1px |
| **Menu/Nav** | Inter ou Poppins | Medium (500) | 14px |
| **Preço** | Inter | Bold (700) | 20-24px |
| **Preço riscado** | Inter | Regular (400) | 14px, text-decoration: line-through, cor cinza |

**Alternativa premium:** Substituir Playfair Display por Cormorant Garamond para títulos mais luxuosos.

---

### 2.3 Espaçamentos e Estética

- **Padding entre seções:** 80-120px desktop / 48-64px mobile
- **Gap do grid de produtos:** 24-32px
- **Border-radius dos botões:** 0px (retangular, estilo premium) ou 4px (suavemente arredondado)
- **Border-radius das imagens:** 0px (quadradas, estilo editorial)
- **Sombras:** Mínimas ou nenhuma (estilo clean)
- **Hover nos produtos:** Escala sutil (transform: scale(1.02)) + segunda imagem
- **Hover nos botões:** Inversão de cores (fundo roxo → fundo branco com borda roxa)
- **Animações:** Fade-in suave ao scroll (AOS ou Elementor motion effects)

---

### 2.4 Layout Detalhado — HOME

```
┌─────────────────────────────────────────────┐
│  BARRA DE BENEFÍCIOS (frete, desconto, etc) │  ← fundo #1F1346, texto branco
├─────────────────────────────────────────────┤
│  MENU: Logo (centro) | Nav | Ícones (🔍🛒) │  ← fundo branco, sticky
├─────────────────────────────────────────────┤
│                                             │
│         HERO BANNER FULL WIDTH              │
│    Imagem lifestyle modelo + overlay         │
│    "La Bella Cerenna"                       │
│    "Versatilidade feminina"                 │
│    [ COMPRE AGORA ]                         │
│                                             │  ← fundo imagem, 100vh ou 80vh
├─────────────────────────────────────────────┤
│                                             │
│    CATEGORIAS EM DESTAQUE                   │
│    ┌──────┐ ┌──────┐ ┌──────┐ ┌──────┐     │
│    │Vestid│ │Blusa │ │Calça │ │Saias │     │
│    │ os   │ │  s   │ │  s   │ │      │     │
│    └──────┘ └──────┘ └──────┘ └──────┘     │  ← cards com imagem + nome
├─────────────────────────────────────────────┤
│                                             │
│    ✨ NOVA COLEÇÃO                          │
│    Imagem grande + grid de 4 produtos       │
│    "Descubra a coleção Primavera 2026"      │
│    [ VER COLEÇÃO ]                          │
│                                             │  ← fundo claro
├─────────────────────────────────────────────┤
│                                             │
│    🔥 PROMOÇÕES                             │
│    Grid 4 colunas                           │
│    Produto com badge "SALE"                 │
│    Preço original riscado + preço promo     │
│                                             │  ← fundo branco
├─────────────────────────────────────────────┤
│                                             │
│    ⭐ MAIS VENDIDOS                         │
│    Carrossel com 8 produtos                 │
│    Navegação por setas                      │
│                                             │  ← fundo #F8F6FF (lilás suave)
├─────────────────────────────────────────────┤
│                                             │
│    BANNER LOOKBOOK / CAMPANHA               │
│    Imagem split (50/50)                     │
│    Texto inspiracional + CTA                │
│                                             │  ← full width
├─────────────────────────────────────────────┤
│                                             │
│    💬 DEPOIMENTOS                           │
│    Carrossel com foto + nome + texto        │
│    Estrelas de avaliação                    │
│                                             │
├─────────────────────────────────────────────┤
│                                             │
│    📸 INSTAGRAM FEED                        │
│    Grid 6 fotos do Instagram                │
│    @cerennaoficial                          │
│    [ SEGUIR NO INSTAGRAM ]                  │
│                                             │
├─────────────────────────────────────────────┤
│                                             │
│    📧 NEWSLETTER                            │
│    "Receba novidades e ofertas exclusivas"  │
│    [ email ] [ INSCREVER-SE ]               │
│                                             │  ← fundo #1F1346
├─────────────────────────────────────────────┤
│                                             │
│    FOOTER                                   │
│    Logo | Links | Contato | Redes | CNPJ    │
│    Criciúma - SC | Pagamentos | Copyright   │
│                                             │  ← fundo #1F1346
└─────────────────────────────────────────────┘
```

---

## 3️⃣ PÁGINA DO PRODUTO — ESTRUTURA IDEAL

### Layout Desktop (2 colunas)

```
┌────────────────────────┬──────────────────────┐
│                        │                      │
│   GALERIA DE IMAGENS   │  INFORMAÇÕES         │
│                        │                      │
│   [Imagem principal]   │  Marca: CERENNA      │
│                        │  Nome do Produto     │
│   [thumb] [thumb]      │  ★★★★★ (23 avaliações)│
│   [thumb] [thumb]      │                      │
│                        │  R$ 189,90           │
│                        │  ou 3x de R$ 63,30   │
│                        │  10% off à vista     │
│                        │                      │
│                        │  COR: ● ● ● ●       │
│                        │                      │
│                        │  TAMANHO:            │
│                        │  [P] [M] [G] [GG]   │
│                        │                      │
│                        │  📏 Tabela de Medidas│
│                        │                      │
│                        │  [ADICIONAR AO       │
│                        │   CARRINHO]          │
│                        │                      │
│                        │  [COMPRAR AGORA]     │
│                        │                      │
│                        │  🚚 Calcular Frete   │
│                        │  [CEP] [Calcular]    │
│                        │                      │
│                        │  ✅ Frete grátis >199│
│                        │  ✅ Troca garantida  │
│                        │  ✅ Pagto seguro     │
│                        │                      │
├────────────────────────┴──────────────────────┤
│                                               │
│  ABAS: Descrição | Medidas | Avaliações       │
│                                               │
│  [Conteúdo da aba selecionada]                │
│                                               │
├───────────────────────────────────────────────┤
│                                               │
│  PRODUTOS RELACIONADOS (carrossel)            │
│  "Você também pode gostar"                    │
│                                               │
├───────────────────────────────────────────────┤
│                                               │
│  VISTOS RECENTEMENTE (carrossel)              │
│                                               │
└───────────────────────────────────────────────┘
```

### Detalhamento dos Elementos:

**Galeria de Imagens:**
- Imagem principal com zoom ao hover (WooCommerce nativo ou plugin)
- Thumbnails na lateral esquerda ou abaixo
- Mínimo 4 fotos: frente, costas, detalhe do tecido, modelo usando
- Fundo branco ou neutro para consistência
- Resolução mínima: 1000x1500px (proporção 2:3)

**Variações:**
- Swatch de cores (bolinhas coloridas, não dropdown)
- Tamanhos em botões retangulares (não dropdown)
- Estoque por variação visível ("Últimas 3 unidades!")

**Descrição Persuasiva:**
- Parágrafo curto com benefícios emocionais
- Lista com bullets dos detalhes técnicos (composição, caimento, ocasião)
- Tom de voz: elegante, direto, aspiracional

**Tabela de Medidas:**
- Modal/popup com medidas em cm
- Ilustração de como medir
- Tamanhos P ao GG com busto, cintura, quadril, comprimento

**CTA:**
- Botão "ADICIONAR AO CARRINHO" — fundo roxo `#673DE6`, texto branco, full width
- Botão "COMPRAR AGORA" — fundo branco, borda roxa (secundário)
- Sticky no mobile (fixo na parte inferior)

**Reviews:**
- Estrelas visuais
- Foto do cliente (opcional)
- Filtro por nota
- "Escrever avaliação" com incentivo (cupom de 5% na próxima compra)

---

## 4️⃣ TEXTOS (COPYWRITING)

### 4.1 Hero Banner — Mensagem Principal

**Opção 1 (Aspiracional):**
> **La Bella Cerenna**
> Versatilidade feminina para cada momento seu.
> [ COMPRE AGORA ]

**Opção 2 (Coleção Nova):**
> **Nova Coleção Primavera 2026**
> Peças que traduzem elegância em cada detalhe.
> [ DESCUBRA A COLEÇÃO ]

**Opção 3 (Promoção):**
> **Até 40% OFF em peças selecionadas**
> Vista-se com estilo por menos. Oferta por tempo limitado.
> [ APROVEITE AGORA ]

---

### 4.2 Barra de Benefícios
```
🚚 Frete grátis acima de R$ 299  |  💳 10% OFF à vista com cupom AVISTA10  |  🔄 Troca fácil em até 30 dias
```

---

### 4.3 Chamadas de Coleção

**Coleção Primavera 2026:**
> **Floresça com estilo**
> Tons vibrantes, tecidos leves e silhuetas que celebram a feminilidade moderna.
> [ VER COLEÇÃO ]

**Coleção Essentials:**
> **Básicos que transformam**
> Peças atemporais para compor looks de qualquer ocasião — do escritório ao happy hour.
> [ EXPLORE OS ESSENCIAIS ]

**Coleção Noite:**
> **Brilhe em cada detalhe**
> Vestidos, conjuntos e acessórios para seus momentos mais especiais.
> [ VER COLEÇÃO NOITE ]

---

### 4.4 Descrições de Coleção (para páginas internas)

**Primavera 2026:**
> A coleção Primavera 2026 da Cerenna é um convite para se reinventar. Inspirada na leveza das flores e na energia da estação, cada peça foi pensada para mulheres que desejam expressar sua personalidade com elegância e conforto. Tecidos fluidos, estampas exclusivas e uma cartela de cores que vai do pastel ao vibrante — porque você merece um guarda-roupa à altura dos seus sonhos.

**Essentials:**
> Toda mulher precisa de peças que funcionem. A linha Essentials reúne os básicos que fazem a diferença: aquela calça que veste perfeitamente, a blusa que combina com tudo e o vestido que resolve qualquer ocasião. Design minimalista, qualidade premium e caimento impecável.

---

### 4.5 Texto — Sobre a Marca

> ## Nossa História
>
> A Cerenna nasceu do desejo de criar moda feminina que une elegância, conforto e personalidade. Acreditamos que cada mulher carrega uma beleza única — e que a roupa certa tem o poder de revelar o melhor de quem você é.
>
> ## Nosso Propósito
>
> Mais do que vender peças, queremos inspirar confiança. Cada coleção é desenvolvida com atenção a cada detalhe: da escolha do tecido ao caimento perfeito, do design sofisticado à acessibilidade de preço. Moda premium não precisa ser inacessível.
>
> ## Nossos Valores
>
> - **Elegância acessível** — Qualidade premium a preços justos
> - **Feminilidade moderna** — Peças que acompanham a mulher real, em todas as suas versões
> - **Atenção ao detalhe** — Do tecido à embalagem, cada etapa importa
> - **Sustentabilidade consciente** — Produção responsável e respeito ao planeta
>
> ## De Criciúma para todo o Brasil
>
> Com raízes em Criciúma - SC, a Cerenna entrega para todo o Brasil com carinho e cuidado em cada pedido. Nosso compromisso é que cada peça chegue até você como uma experiência — da caixa ao espelho.

---

### 4.6 Títulos e Subtítulos que Convertem

| Seção | Título | Subtítulo |
|-------|--------|-----------|
| Categorias | **Encontre seu estilo** | Navegue por categorias |
| Nova Coleção | **Acabou de chegar** | Peças exclusivas da nova temporada |
| Promoções | **Ofertas imperdíveis** | Até 40% OFF em peças selecionadas |
| Best Sellers | **As mais desejadas** | O que nossas clientes mais amam |
| Lookbook | **Vista a coleção** | Inspiração para seus próximos looks |
| Depoimentos | **O que nossas clientes dizem** | Mais de 5.000 mulheres já vestem Cerenna |
| Newsletter | **Faça parte do nosso mundo** | Receba novidades, lançamentos e ofertas exclusivas |
| Instagram | **Siga a Cerenna** | @cerennaoficial |

---

### 4.7 Descrição Modelo de Produto

> **Vestido Midi Floral — Coleção Primavera 2026**
>
> Elegância em forma de vestido. O Midi Floral combina estampa exclusiva com caimento fluido, perfeito para ocasiões que pedem sofisticação e conforto. Tecido leve com toque acetinado.
>
> **Detalhes:**
> - Composição: 95% Poliéster, 5% Elastano
> - Caimento: Soltinho, modelagem regular
> - Comprimento: Midi (abaixo do joelho)
> - Fechamento: Zíper invisível lateral
> - Ocasião: Casual chic, trabalho, eventos
>
> **Dica de estilo:** Combine com sandália de tiras e bolsa estruturada para um look sofisticado, ou tênis branco para um visual casual e moderno.

---

## 5️⃣ PLUGINS ESSENCIAIS — WORDPRESS + WOOCOMMERCE

### Plugins Obrigatórios

| Plugin | Função | Por que é essencial |
|--------|--------|---------------------|
| **WooCommerce** | E-commerce completo | Base da loja: produtos, carrinho, checkout, pagamentos |
| **Elementor Pro** | Page builder visual | Criar layouts customizados sem código, drag-and-drop |
| **Rank Math SEO** | Otimização SEO | Meta tags, sitemap, schema markup, análise de conteúdo |
| **WP Rocket** | Cache e performance | Reduz tempo de carregamento em até 70% |
| **Smush / ShortPixel** | Otimização de imagens | Comprime imagens sem perder qualidade (essencial para moda) |
| **CartFlows** | Funil de vendas | Checkout otimizado, upsell, order bumps |
| **WooCommerce Variation Swatches** | Swatch de cores/tamanhos | Substitui dropdowns por botões visuais de cor e tamanho |
| **YITH WooCommerce Wishlist** | Lista de desejos | Cliente salva produtos para comprar depois |
| **MailerLite / Mailchimp for WP** | E-mail marketing | Captura de leads, automações, newsletter |
| **OptinMonster / Starter Templates** | Popups inteligentes | Captura de e-mail, exit intent, oferta especial |

### Plugins Recomendados

| Plugin | Função |
|--------|--------|
| **WooCommerce Abandoned Cart Recovery (SUSPENDED) ou CartBounty** | Recuperação de carrinho abandonado via e-mail/WhatsApp |
| **Jetrocket / JetWooBuilder** | Widgets avançados para WooCommerce no Elementor |
| **Instagram Feed (Smash Balloon)** | Exibir feed do Instagram no site |
| **WP WhatsApp Chat** | Botão flutuante de WhatsApp |
| **Complianz** | LGPD — Banner de cookies e política de privacidade |
| **Wordfence** | Segurança — Firewall e proteção contra ataques |
| **UpdraftPlus** | Backup automático do site |
| **WooCommerce Extra Product Options** | Campos personalizados no produto (gravação, personalização) |
| **Brazilian Market on WooCommerce** | CPF, CNPJ, bairro, correios — essencial para lojas BR |
| **PagSeguro / Mercado Pago / Pix** | Gateways de pagamento brasileiros |

### Tema Recomendado

**Opção 1 (Recomendada):** Starter theme do Elementor (Hello Elementor) — leve e totalmente customizável
**Opção 2:** Astra — compatível com Elementor, rápido, templates prontos para moda
**Opção 3:** Flavflavor Flavor — theme específico para WooCommerce

**Recomendação final:** Hello Elementor + Elementor Pro. Controle total do design sem overhead de tema.

---

## 6️⃣ SEO + PERFORMANCE

### 6.1 Meta Titles e Descriptions

**Home:**
```
Title: Cerenna | Moda Feminina Premium — Elegância e Estilo
Description: Descubra a coleção Cerenna de moda feminina. Vestidos, blusas, calças e mais com design sofisticado e preços acessíveis. Frete grátis acima de R$299.
```

**Loja:**
```
Title: Loja Cerenna — Todas as Peças | Moda Feminina Online
Description: Explore o catálogo completo da Cerenna. Filtre por categoria, tamanho e cor. Novidades toda semana com até 40% OFF.
```

**Categoria (ex: Vestidos):**
```
Title: Vestidos Femininos — Midi, Longo e Curto | Cerenna
Description: Vestidos para todas as ocasiões. Do casual ao sofisticado, encontre o modelo perfeito com caimento impecável. Compre online com troca fácil.
```

**Produto (modelo):**
```
Title: Vestido Midi Floral Cerenna — Primavera 2026
Description: Vestido midi floral com tecido acetinado e caimento fluido. Disponível do P ao GG. Parcele em até 3x sem juros. Frete grátis.
```

### 6.2 URLs Amigáveis

```
✅ cerenna.com.br/vestidos/vestido-midi-floral
✅ cerenna.com.br/colecao/primavera-2026
✅ cerenna.com.br/sobre
✅ cerenna.com.br/politica-de-trocas

❌ cerenna.com.br/?p=123
❌ cerenna.com.br/product/id-456
```

**Config WordPress:** Configurações → Links permanentes → "Nome do post" (`/%postname%/`)
**WooCommerce:** Loja base = `/loja/`, Categoria = `/categoria/`, Produto = `/produto/`

### 6.3 Imagens Otimizadas

- **Formato:** WebP (com fallback JPG via ShortPixel/Smush)
- **Tamanhos definidos:**
  - Hero: 1920×1080px (max 200KB)
  - Produto principal: 1000×1500px (max 150KB)
  - Thumbnail: 400×600px (max 50KB)
  - Categoria: 600×600px (max 80KB)
- **Lazy loading:** Ativo em todas as imagens abaixo do fold
- **Alt text:** Descritivo com palavra-chave (ex: "vestido midi floral cerenna primavera 2026")
- **Nome do arquivo:** vestido-midi-floral-cerenna.webp (não IMG_20260227.jpg)

### 6.4 Performance e Carregamento

**Metas:**
- **LCP (Largest Contentful Paint):** < 2.5s
- **FID (First Input Delay):** < 100ms
- **CLS (Cumulative Layout Shift):** < 0.1
- **PageSpeed Score:** > 85 mobile, > 90 desktop

**Ações:**
1. **WP Rocket:** Cache de página, minificação CSS/JS, lazy load, preload fonts
2. **CDN:** Cloudflare (gratuito) para servir assets globalmente
3. **Hosting:** Hostinger Business / CloudWays / Umbler (servidor otimizado para WP)
4. **Database:** Limpar revisões, transients e spam com WP-Optimize
5. **Fontes:** Hospedar Google Fonts localmente (GDPR + performance)
6. **Critical CSS:** Gerar via WP Rocket para renderização acima do fold
7. **Prefetch DNS:** Para domínios de terceiros (analytics, fonts, instagram)

### 6.5 Mobile-First

- Todo o design começa pelo mobile no Elementor
- Menu hamburger com categorias, busca e ícone de carrinho
- Botão "Adicionar ao carrinho" fixo na parte inferior (sticky)
- Imagens de produto com swipe/carrossel
- Filtros em modal/drawer (não sidebar)
- Checkout simplificado em uma página
- Touch targets mínimo 44x44px
- Font-size mínimo 16px (evita zoom no iOS)

---

## 7️⃣ FUNIL DE CONVERSÃO

### 7.1 Captura de E-mail

**Pontos de captura:**
1. **Popup de boas-vindas** (após 5s ou 50% scroll) — "Ganhe 10% OFF no primeiro pedido"
2. **Barra fixa no topo** — "Inscreva-se e receba ofertas exclusivas"
3. **Seção newsletter** na home — campo de e-mail integrado
4. **Exit-intent popup** — "Esqueceu algo? Leve 15% OFF agora"
5. **Checkbox no checkout** — "Quero receber novidades por e-mail"

**Ferramenta:** MailerLite (gratuito até 1.000 assinantes, automação inclusa)

### 7.2 Ofertas e Popups Inteligentes

| Gatilho | Oferta | Quando |
|---------|--------|--------|
| Primeira visita | 10% OFF (cupom BEMVINDA) | Popup após 5s |
| Exit intent | "Espere! Leve 15% OFF" | Ao mover mouse para fechar |
| Carrinho > R$250 | "Frete grátis acima de R$299! Falta pouco!" | Banner no carrinho |
| Produto visto 2x | "Este produto está quase esgotando!" | Notificação sutil |
| Aniversário | Cupom especial de aniversário | E-mail automático |

### 7.3 Carrinho Abandonado

**Sequência de e-mails:**
1. **1 hora depois:** "Você esqueceu algo no carrinho!" — foto do produto + link direto
2. **24 horas depois:** "Suas peças estão esperando por você" — urgência sutil
3. **48 horas depois:** "Última chance! 10% OFF para finalizar seu pedido" — cupom exclusivo

**Ferramentas:** CartBounty (WooCommerce) + MailerLite/Mailchimp

**WhatsApp:** Integração com CartBounty para enviar lembrete via WhatsApp (taxa de abertura muito superior ao e-mail)

### 7.4 Cross-sell e Upsell

**Cross-sell (produtos complementares):**
- Na página do produto: "Complete o look" — exibir acessórios + peças que combinam
- No carrinho: "Clientes que compraram este item também compraram..."
- No checkout: Order bump — "Adicione este cinto por apenas R$49,90"

**Upsell (produto superior):**
- Na página do produto: "Versão premium deste vestido com tecido italiano"
- Pós-compra: "Parabéns pela compra! Que tal completar o look com 20% OFF?"

**Configuração:** WooCommerce nativo (campos de cross-sell e upsell por produto) + CartFlows para pós-compra.

### 7.5 Prova Social

1. **Reviews com foto** na página do produto (plugin: Judge.me ou ReviewX)
2. **Contador de vendas** — "Mais de 500 vendidos"
3. **Notificação em tempo real** — "Maria de SP acabou de comprar este vestido" (plugin: TrustPulse ou WPfomify)
4. **Selo de loja confiável** — Ebit, Reclame Aqui, Google Reviews
5. **UGC (conteúdo do cliente)** — Feed de clientes usando as peças (@cerenna)

---

## 8️⃣ RESPONSIVO E ACESSÍVEL

### 8.1 Breakpoints

| Dispositivo | Largura | Colunas do grid | Notas |
|-------------|---------|-----------------|-------|
| **Mobile** | 320-767px | 2 colunas produtos | Menu hamburger, CTA sticky |
| **Tablet** | 768-1024px | 3 colunas produtos | Sidebar colapsada, grid adaptativo |
| **Desktop** | 1025px+ | 4 colunas produtos | Layout completo, hover effects |

### 8.2 Adaptações Mobile

- **Header:** Logo centralizado, hamburger à esquerda, carrinho à direita
- **Hero:** Imagem recortada para vertical (768×750px), texto menor
- **Produtos:** Grid 2 colunas, informações abaixo da imagem
- **Filtros:** Botão "Filtrar" abre drawer/modal lateral
- **Produto individual:** Galeria em carrossel swipe, informações empilhadas
- **Checkout:** Campos full-width, teclado numérico para CEP/telefone
- **CTA:** Botão "Adicionar ao carrinho" fixo no bottom (sticky)
- **Navegação:** Bottom bar com Home, Loja, Carrinho, Conta

### 8.3 Adaptações Tablet

- **Header:** Similar ao desktop, mas com menu hamburger
- **Grid:** 3 colunas para categorias e produtos
- **Produto individual:** 2 colunas (galeria + informações)
- **Sidebar:** Colapsada por padrão

### 8.4 Acessibilidade

- **Contraste:** Ratio mínimo 4.5:1 para texto (WCAG AA)
- **Alt text:** Em todas as imagens
- **Navegação por teclado:** Tab order lógico
- **Focus states:** Visíveis em todos os elementos interativos
- **Aria labels:** Em ícones e botões sem texto
- **Skip to content:** Link oculto para navegação por teclado
- **Formulários:** Labels visíveis, mensagens de erro claras

---

## 9️⃣ CHECKLIST DE PUBLICAÇÃO

### Pré-lançamento

- [ ] Domínio configurado (cerenna.com.br) e SSL ativo (HTTPS)
- [ ] Hospedagem WordPress otimizada contratada
- [ ] WordPress + WooCommerce instalados e configurados
- [ ] Tema Hello Elementor + Elementor Pro instalados
- [ ] Todos os plugins instalados e configurados
- [ ] Páginas criadas com conteúdo final
- [ ] Mínimo 20 produtos cadastrados com fotos, descrições e variações
- [ ] Gateway de pagamento configurado (Pix, Cartão, Boleto)
- [ ] Cálculo de frete configurado (Correios/Melhor Envio)
- [ ] Política de trocas, privacidade e termos publicados
- [ ] Favicon e logo em todas as variações
- [ ] Meta titles e descriptions em todas as páginas
- [ ] Google Analytics 4 configurado
- [ ] Google Search Console configurado e sitemap enviado
- [ ] Teste completo do fluxo de compra (do produto ao checkout)
- [ ] Teste em 3+ dispositivos (mobile, tablet, desktop)
- [ ] Teste em 3+ navegadores (Chrome, Safari, Firefox)
- [ ] Velocidade verificada no PageSpeed Insights (> 85)
- [ ] Popup de newsletter configurado
- [ ] WhatsApp flutuante funcionando
- [ ] Emails transacionais testados (confirmação de pedido, envio, etc.)
- [ ] Backup automático configurado
- [ ] Segurança (Wordfence) ativa
- [ ] Cookie consent (LGPD) ativo
- [ ] Redirecionamentos 301 configurados (se migração)
- [ ] Redes sociais linkadas no footer
- [ ] Feed Instagram integrado
- [ ] Teste de cálculo de frete com CEPs reais
- [ ] Teste de cupom de desconto

### Pós-lançamento

- [ ] Monitorar Google Analytics nos primeiros 7 dias
- [ ] Verificar indexação no Google Search Console
- [ ] Configurar automação de carrinho abandonado
- [ ] Enviar primeira newsletter de lançamento
- [ ] Criar campanhas no Google Ads e Meta Ads
- [ ] Solicitar primeiras avaliações de clientes
- [ ] Monitorar velocidade e uptime semanalmente

---

## 🎨 SUGESTÕES DE IMAGENS E ESTILO VISUAL

### Estilo das Fotos

- **Fotos de produto:** Fundo branco puro (#FFFFFF) ou cinza claríssimo (#F5F5F5)
- **Fotos lifestyle:** Iluminação natural, ambientes urbanos sofisticados ou estúdio clean
- **Modelos:** Diversidade de corpos e tons de pele
- **Pós-produção:** Clean, sem filtros pesados, cores fiéis ao produto
- **Proporção:** 2:3 (vertical) para produtos, 16:9 para banners

### Bancos de Imagem (para mockup/placeholder)

- **Unsplash** — Fotos gratuitas de alta qualidade
- **Pexels** — Fotos gratuitas, boa seleção de moda
- **Burst (Shopify)** — Fotos de moda e lifestyle

### Elementos Visuais

- **Ícones:** Lineares, finos (estilo Phosphor Icons ou Feather Icons)
- **Ilustrações:** Não usar — manter fotografia pura
- **Padrões:** Nenhum — design clean e minimalista
- **Bordas:** Finíssimas (1px #DADCE0) apenas onde necessário

---

## 📊 RESUMO FINAL — STACK TÉCNICO

| Componente | Solução |
|------------|---------|
| **CMS** | WordPress 6.x |
| **E-commerce** | WooCommerce 9.x |
| **Page Builder** | Elementor Pro |
| **Tema** | Hello Elementor |
| **SEO** | Rank Math |
| **Performance** | WP Rocket + Cloudflare CDN |
| **Imagens** | ShortPixel (WebP) |
| **E-mail Marketing** | MailerLite |
| **Pagamentos** | Mercado Pago / PagSeguro + Pix |
| **Frete** | Melhor Envio / Correios |
| **Segurança** | Wordfence + Complianz (LGPD) |
| **Backup** | UpdraftPlus |
| **Hospedagem** | Hostinger Business ou CloudWays |
| **Domínio** | cerenna.com.br (Registro.br) |
| **Analytics** | Google Analytics 4 + Search Console |

---

> **Este documento é seu guia completo para construir a loja Cerenna no WordPress.**
> Siga a ordem: hospedagem → WordPress → tema → plugins → design → conteúdo → testes → lançamento.
> Cada seção pode ser executada de forma independente por diferentes profissionais (dev, designer, copywriter, SEO).

*Documento gerado em 27/02/2026 — Versão 1.0*
