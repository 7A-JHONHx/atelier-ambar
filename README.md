# Atelier Âmbar

Vitrine demonstrativa de moda e perfumaria em WordPress e WooCommerce, com catálogo responsivo, busca, filtro por categoria, preços demonstrativos e atendimento via WhatsApp.

Não há carrinho, checkout ou processamento de pagamentos. Os conteúdos, imagens de demonstração, preços e identidade visual são exemplos para fins de portfólio.

## Instalação

1. Instale WordPress e ative WooCommerce.
2. Copie a pasta `tema/atelier-ambar` para `wp-content/themes/`.
3. Ative o tema Atelier Âmbar em Aparência > Temas.
4. Opcionalmente, no ambiente de testes, execute `wp eval-file seed-demo.php` com WP-CLI a partir deste repositório (indicando `--path` para sua instalação WordPress).
5. Em Aparência > Personalizar > Informações da loja, configure o endereço, horário, história e WhatsApp próprios.
6. Gerencie produtos, imagens, preços e categorias pelo painel WooCommerce. Ajuste as configurações de demonstração antes de publicar.

O arquivo `blueprint.json` descreve a configuração de demonstração para WordPress Playground, após disponibilizar a pasta do tema.

## Segurança

Nenhuma credencial, banco de dados, instalação de WordPress, configuração de servidor ou dados de cliente fazem parte deste repositório. Mantenha credenciais no ambiente local e use HTTPS em produção.

## Versões

O histórico público preserva a implementação inicial e os ajustes posteriores na responsividade.