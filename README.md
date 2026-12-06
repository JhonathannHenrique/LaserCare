# LaserCare

Site institucional de página única para um enfermeiro de Joinville/SC, feito com HTML, CSS e JavaScript puros e formulário de contato em PHP.

## Sobre o projeto

Página de apresentação profissional: quem é o enfermeiro, suas especializações, experiências e formas de contato. O visitante pode falar pelo WhatsApp, acessar as redes sociais ou enviar uma mensagem pelo formulário, que é encaminhada por e-mail por um script PHP. O layout foi escrito à mão, sem framework, com uma folha de estilos separada para a responsividade.

## Funcionalidades

- Seções de início, sobre, especializações, trabalhos e contato, com navegação por âncoras.
- Menu hambúrguer animado (SVG) que abre o menu em tela cheia e fecha ao escolher uma seção.
- Animações de entrada ao rolar a página com a biblioteca AOS.
- Faixa de texto com rolagem contínua na seção "Sobre".
- Botão "Fale Comigo" com rolagem suave escrita em JavaScript (easing próprio com `requestAnimationFrame`).
- Botões flutuantes de voltar ao topo e de WhatsApp, que aparecem depois que a página é rolada.
- Formulário de contato (nome, telefone, e-mail e mensagem) enviado por `php/enviarEmail.php`, que trata os campos com `htmlspecialchars` e envia o e-mail com a função `mail()`.
- Links para Instagram, LinkedIn e consulta de registro no COREN.
- Fonte Clash Grotesk hospedada no próprio projeto e ícones do Bootstrap Icons.

## Tecnologias

- HTML5
- CSS3 (layout e responsividade em arquivos separados)
- JavaScript puro
- PHP (envio do formulário)
- AOS (Animate On Scroll)
- Bootstrap Icons
- Fonte Clash Grotesk

## Como rodar localmente

Para ver só o visual, basta abrir `SiteLaserCare/index.html` no navegador.

Para testar o formulário de contato é preciso um servidor com PHP e envio de e-mail configurado:

```bash
cd SiteLaserCare
php -S localhost:8000
# abra http://localhost:8000
```

O servidor embutido do PHP serve as páginas, mas o envio só funciona se a função `mail()` estiver configurada na máquina (por exemplo, com sendmail ou um relay SMTP). O destinatário das mensagens é definido em `php/enviarEmail.php`.

## Estrutura de pastas

```
SiteLaserCare/
├── index.html
├── php/
│   └── enviarEmail.php      # recebe o formulário e envia o e-mail
└── assets/
    ├── css/
    │   ├── style.css         # estilos principais
    │   ├── responsividade.css
    │   └── clash-grotesk.css # declaração da fonte
    ├── js/
    │   ├── actionButton.js   # botões flutuantes (topo e WhatsApp)
    │   ├── header.js         # menu em tela cheia
    │   ├── menu.js
    │   ├── slideSobre.js     # faixa com rolagem contínua
    │   └── slidePortfolio.js
    ├── fonts/                # Clash Grotesk
    └── img/                  # logos e foto
```

## Autor

**Jhonathan Henrique** · [jhonathanhenrique.com.br](https://jhonathanhenrique.com.br) · [LinkedIn](https://www.linkedin.com/in/jhonathannhenrique/)
