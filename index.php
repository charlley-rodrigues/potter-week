<!doctype html>
<html lang="pt-BR">
<head>
  <!--
    Potter Week - Página inicial
    Desenvolvido para avaliação individual da disciplina Web II (2º bimestre)
    Estrutura: HTML, CSS customizado, navegação temática, conteúdo contextualizado.
    Comentários explicativos em cada bloco principal.
  -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Potter Week - IFPB Campus Santa Luzia</title>
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&display=swap" rel="stylesheet">
  <style>
      /*
        Animações mágicas para elementos visuais
        floating: efeito de flutuação
        sparkle: efeito de brilho
      */
    @keyframes floating {
      0% { transform: translateY(0px); }
      50% { transform: translateY(-10px); }
      100% { transform: translateY(0px); }
    }
    @keyframes sparkle {
      0% { opacity: 0; }
      50% { opacity: 1; }
      100% { opacity: 0; }
    }
    *{box-sizing:border-box;margin:0;padding:0}
    /* Reset e base para layout flexível e responsivo */
    body{
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(180deg,#0f172a 0%,#071032 100%);
      background-image: 
        url("data:image/svg+xml,%3Csvg width='6' height='6' viewBox='0 0 6 6' xmlns='http://www.w3.org/2000/svg'%3E%3Ccircle cx='3' cy='3' r='1' fill='%23ffffff10'/%3E%3C/svg%3E"),
        linear-gradient(180deg,#0f172a 0%,#071032 100%);
      color:#f1f1f1;
      display:flex;
      flex-direction:column;
      min-height:100vh;
      overflow-x:hidden;
    }
      /*
        Barra de navegação fixa no topo, com tema Potter Week
        Links principais: Início e Programação
      */
    nav {
      background: rgba(15, 23, 42, 0.95);
      padding: 1rem;
      position: fixed;
      width: 100%;
      top: 0;
      z-index: 1000;
      box-shadow: 0 2px 15px rgba(255, 215, 0, 0.1);
      border-bottom: 1px solid rgba(255, 215, 0, 0.1);
    }
    .nav-container {
      max-width: 1200px;
      margin: 0 auto;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .nav-logo {
      font-family: 'Cinzel', serif;
      font-size: 1.4em;
      font-weight: bold;
      background: linear-gradient(90deg, #ffd700, #ff4d00);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      text-decoration: none;
      text-shadow: 0 0 10px rgba(255, 215, 0, 0.3);
    }
      /*
        Links da nav bar com efeito de destaque ao passar o mouse
      */
    .nav-links {
      display: flex;
      gap: 2rem;
    }
    .nav-links a {
      color: #ffd700;
      text-decoration: none;
      transition: all 0.3s ease;
      font-family: 'Cinzel', serif;
      position: relative;
    }
    .nav-links a:hover {
      color: #fff;
      text-shadow: 0 0 10px rgba(255, 215, 0, 0.5);
    }
    .nav-links a::after {
      content: '';
      position: absolute;
      width: 0;
      height: 2px;
      bottom: -5px;
      left: 50%;
      background: linear-gradient(90deg, #ffd700, #ff4d00);
      transition: all 0.3s ease;
      transform: translateX(-50%);
    }
    .nav-links a:hover::after {
      width: 100%;
    }
    @media (max-width: 768px) {
      .nav-links {
        display: none;
      }
    }
    header{
      text-align:center;
      padding:100px 20px 20px;
    }
      /*
        Título principal com fonte temática e efeito dourado
      */
    header h1{
      font-family: 'Cinzel', serif;
      font-size:2.2em;
      background:linear-gradient(90deg, #ffd700, #ff4d00);
      -webkit-background-clip:text;
      -webkit-text-fill-color:transparent;
      text-shadow: 0 0 10px rgba(255, 215, 0, 0.3);
    }
    header p{
      color:#ffd700;
      font-size:1.1em;
      margin-top:10px;
      text-shadow: 0 0 10px rgba(255, 215, 0, 0.2);
    }
    .hero{
      text-align:center;
      margin-top:40px;
      padding:20px;
      position: relative;
    }
      /*
        Imagem central do Harry Potter, responsiva e com efeito de brilho
      */
    .hero img{
      max-width: 100%;
      width: auto;
      height: auto;
      filter:drop-shadow(0 0 20px rgba(255, 215, 0, 0.4));
      margin-bottom:20px;
      transition: transform 0.3s ease;
      border-radius: 10px;
    }
    .hero img:hover {
      transform: scale(1.02);
    }
    .btn{
      background:linear-gradient(90deg, #ffd700, #ff4d00);
      border:none;
      padding:12px 24px;
      border-radius:10px;
      color:#000;
      font-weight:600;
      text-decoration:none;
      font-size:16px;
      transition:.3s;
      font-family: 'Cinzel', serif;
    }
      /*
        Botão de ação principal, com efeito de destaque ao passar o mouse
      */
    .btn:hover{
      transform:scale(1.05);
      box-shadow:0 4px 18px rgba(255, 215, 0, 0.4);
    }
    section{
      max-width:900px;
      margin:60px auto;
      padding:0 20px;
      text-align:center;
      position: relative;
    }
      /*
        Seções de conteúdo com títulos temáticos e divisores decorativos
      */
    section h2{
      font-family: 'Cinzel', serif;
      font-size:1.8em;
      color:#ffd700;
      margin-bottom:20px;
      text-shadow: 0 0 10px rgba(255, 215, 0, 0.3);
      position: relative;
      display: inline-block;
    }
    section h2::after {
      content: '';
      position: absolute;
      width: 60%;
      height: 2px;
      bottom: -8px;
      left: 20%;
      background: linear-gradient(90deg, transparent, #ffd700, transparent);
    }
    section p{
      color:#ffd700;
      line-height:1.8;
      opacity: 0.9;
      font-size: 1.1em;
    }
    .magical-text {
      position: relative;
      padding: 20px;
      background: rgba(255, 215, 0, 0.05);
      border-radius: 15px;
      margin: 20px 0;
      border: 1px solid rgba(255, 215, 0, 0.1);
    }
      /*
        Caixa de texto especial para destacar descrições mágicas
        Inclui ícones e efeitos visuais
      */
    .magical-text::before,
    .magical-text::after {
      content: "⚡";
      position: absolute;
      opacity: 0.3;
      font-size: 1.5em;
    }
    .magical-text::before {
      left: -10px;
      top: -10px;
    }
    .magical-text::after {
      right: -10px;
      bottom: -10px;
    }
    section p strong {
      color: #ff4d00;
      text-shadow: 0 0 5px rgba(255, 77, 0, 0.3);
    }
      /*
        Rodapé com reforço do objetivo do projeto
      */
    footer{
      margin-top:auto;
      text-align:center;
      border-top: 1px solid rgba(255, 215, 0, 0.1);
      padding:20px;
      font-size:14px;
      color:#8eaee0;
      background:rgba(255,255,255,0.03);
    }
  </style>
</head>
<body>
  <!-- Navegação principal -->
  <nav>
    <div class="nav-container">
      <a href="index.php" class="nav-logo">Potter Week</a>
      <div class="nav-links">
        <a href="index.php">Início</a>
        <a href="potter_week.php">Programação</a>
      </div>
    </div>
  </nav>

  <header>
    <!-- Título e descrição principal -->
    <h1>Potter Week - IFPB Campus Santa Luzia</h1>
    <p class="magical-text">Uma semana mágica de ciência, cultura e tecnologia inspirada no universo Harry Potter ⚡✨</p>
  </header>

  <div class="hero">
    <!-- Imagem central temática -->
    <img src="harry-potter.jpg" alt="Harry Potter">
    <br>
    <br>
    <br>
    <a href="potter_week.php" class="btn">Ver programação e se inscrever</a>
  </div>

  <section>
    <!-- Seção: O que é a Potter Week? -->
    <h2>🪄 O que é a Potter Week?</h2>
    <p class="magical-text">
      A <strong>Potter Week</strong> é um evento temático mágico promovido pelo <strong>IFPB – Campus Santa Luzia</strong>, 
      que une o encantador universo de Harry Potter com o fascinante mundo da Ciência e Tecnologia. ✨
      <br><br>
      Durante uma semana inteira, o campus se transforma em <strong>Hogwarts</strong>, a famosa escola de magia e bruxaria! 
      Os corredores ganham vida com decorações temáticas, os estudantes se tornam bruxos e bruxas em treinamento, 
      e as atividades mesclam diversão, aprendizado e criatividade.
      <br><br>
      Ao longo do evento, acontecem oficinas, palestras, gincanas e desafios, todos inspirados no universo criado por 
      <strong>J.K. Rowling</strong>, mas com um toque científico e educativo. É uma experiência que estimula o conhecimento, 
      o trabalho em equipe e, claro, a magia da imaginação! 🏰⚡
    </p>
  </section>

  <section>
    <!-- Seção: Atividades e Casas -->
    <h2>🧙‍♀️ Atividades e Casas</h2>
    <p class="magical-text">
      Assim como em <strong>Hogwarts</strong>, todos os participantes são sorteados em uma das quatro casas:
      <br>
      <strong>Grifinória</strong> 🦁, símbolo da coragem e da bravura;
      <br>
      <strong>Sonserina</strong> 🐍, símbolo da ambição e da astúcia;
      <br>
      <strong>Corvinal</strong> 🦅, símbolo da inteligência e da sabedoria;
      <br>
      <strong>Lufa-Lufa</strong> 🦡, símbolo da lealdade e do trabalho em equipe.
      <br><br>
      Cada casa compete em diversas atividades e desafios, que envolvem desde testes de conhecimento e 
      experimentos científicos até jogos, apresentações e dinâmicas criativas. A cada tarefa cumprida, 
      os participantes acumulam pontos para sua casa, em busca da Taça das Casas! ⭐
      <br><br>
      No final da semana, as casas que mais se destacarem serão reconhecidas e premiadas por seu 
      desempenho, espírito de equipe e dedicação. 🏆✨
      <br><br>
      Mais do que um evento, a <strong>Potter Week</strong> é uma oportunidade de vivenciar a magia do 
      aprendizado, celebrando o conhecimento e a imaginação de um jeito único e inesquecível! 🪄📚
    </p>
  </section>

  <footer>
    <!-- Rodapé reforçando que é projeto individual para avaliação -->
    <p class="magical-text" style="margin: 0;">
      &copy; 2025 IFPB - Campus Santa Luzia • Desenvolvido para a disciplina Web II ✨
    </p>
  </footer>
</body>
</html>
