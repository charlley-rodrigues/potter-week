<?php

/*
  Potter Week - Projeto individual para recuperação de Web II (2º bimestre)
  Desenvolvido por Charley Rodrigues da Silva
  Objetivo: Demonstrar uso de arrays, laços de repetição, funções personalizadas, validação de formulários e saída dinâmica em PHP.
  Estrutura:
    - Arrays para eventos e casas
    - Laços for/foreach para exibição dinâmica
    - Funções para sanitização, validação e busca
    - Formulário com validação e feedback visual
    - Comentários explicativos em todo o código
*/
// Arquivo principal do projeto Potter Week

session_start();

// ----- Dados fixos (poderiam vir de um BD) -----
// Array de eventos do Potter Week
$events = [
    [
        'id' => 1,
        'title' => 'Abertura e cerimônia das casas',
        'time' => '2025-11-10 09:00',
        'house' => 'Geral',
        'speaker' => 'Coordenação IFPB - Santa Luzia',
        'desc' => 'Cerimônia de abertura com sorteio de atividades por casas e orientação geral do evento.'
    ],
    [
        'id' => 2,
        'title' => 'Oficina de Poções (Química divertida)',
        'time' => '2025-11-10 11:00',
        'house' => 'Sonserina',
        'speaker' => 'Prof. Leonardo',
        'desc' => 'Experimentos seguros que remetem a poções usando conceitos de química do cotidiano.'
    ],
    [
        'id' => 3,
        'title' => 'Defesa Contra as Artes das Trevas (Segurança digital)',
        'time' => '2025-11-11 14:00',
        'house' => 'Corvinal',
        'speaker' => 'Prof. Diego',
        'desc' => 'Palestra sobre segurança na internet, privacidade e cuidados para estudantes.'
    ],
    [
        'id' => 4,
        'title' => 'Quadribol Improvisado',
        'time' => '2025-11-12 08:00',
        'house' => 'Grifinória',
        'speaker' => 'Prof. Denis',
        'desc' => 'Torneio amistoso adaptado com regras para diversão e integração entre as casas.'
    ],
    [
        'id' => 5,
        'title' => 'Maratona de Leitura: Mundo Bruxo',
        'time' => '2025-11-12 16:00',
        'house' => 'Lufa-Lufa',
        'speaker' => 'Biblioteca do Campus',
        'desc' => 'Sessão coletiva de leitura e discussão de trechos selecionados da saga.'
    ],
];

// ----- Armazenamento de inscrições em sessão -----
// Inicializa array de inscrições na sessão, se não existir
if (!isset($_SESSION['registrations'])) {
  $_SESSION['registrations'] = [];
}

// ----- Funções auxiliares -----
// Funções utilitárias para sanitização, validação e busca de eventos
/**
 * Sanitiza uma string para evitar XSS e espaços extras
 */
function sanitize($str) {
  // Remove espaços extras e caracteres perigosos para evitar XSS
  return htmlspecialchars(trim($str), ENT_QUOTES, 'UTF-8');
}

/**
 * Valida se o e-mail é válido
 */
function valid_email($email) {
  // Verifica se o e-mail informado é válido
  return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Busca evento pelo id no array de eventos
 */
function find_event($events, $id) {
  // Percorre o array de eventos e retorna o evento correspondente ao id
  for ($i = 0; $i < count($events); $i++) {
    if ($events[$i]['id'] == $id) {
      return $events[$i];
    }
  }
  return null;
}

// ----- Processamento do formulário -----
$errors = [];
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = isset($_POST['name']) ? sanitize($_POST['name']) : '';
    $email = isset($_POST['email']) ? sanitize($_POST['email']) : '';
    $house = isset($_POST['house']) ? sanitize($_POST['house']) : '';
    $event_id = isset($_POST['event_id']) ? intval($_POST['event_id']) : 0;

    if ($name === '') $errors[] = 'O nome é obrigatório.';
    if ($email === '' || !valid_email($email)) $errors[] = 'E-mail inválido.';
    if ($house === '') $errors[] = 'Selecione uma casa.';

    $selected_event = find_event($events, $event_id);
    if (!$selected_event) $errors[] = 'Evento selecionado inválido.';

    if (empty($errors)) {
        $registration = [
            'name' => $name,
            'email' => $email,
            'house' => $house,
            'event' => $selected_event['title'],
            'event_id' => $selected_event['id'],
            'time' => date('Y-m-d H:i:s')
        ];

        $_SESSION['registrations'][] = $registration;

        $success = "Inscrição de <strong>{$name}</strong> realizada com sucesso para: <em>{$selected_event['title']}</em>";

        $name = $email = $house = '';
        $event_id = 0;
    }
}

// ----- Casas -----
$houses = ['Grifinória', 'Sonserina', 'Corvinal', 'Lufa-Lufa'];

?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Potter Week - IFPB Campus Santa Luzia</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&display=swap');
        *{box-sizing:border-box;margin:0;padding:0}
        body{
            font-family:'Poppins',sans-serif;
            background:linear-gradient(180deg,#0f172a 0%,#071032 100%);
            color:#e6eef8;
            line-height:1.5;
            padding-top:70px;
        }
        .container{max-width:1100px;margin:0 auto;padding:24px}
        nav{
            background:rgba(15,23,42,0.95);
            padding:1rem;
            position:fixed;
            width:100%;
            top:0;
            z-index:1000;
            box-shadow:0 2px 15px rgba(255,215,0,0.1);
            border-bottom:1px solid rgba(255,215,0,0.1);
        }
        .nav-container{max-width:1200px;margin:0 auto;display:flex;justify-content:space-between;align-items:center}
        .nav-logo{
            font-family:'Cinzel',serif;
            font-size:1.4em;
            font-weight:bold;
            background:linear-gradient(90deg,#ffd700,#ff4d00);
            -webkit-background-clip:text;
            -webkit-text-fill-color:transparent;
            text-decoration:none;
        }
        .nav-links{display:flex;gap:2rem}
        .nav-links a{
            color:#ffd700;text-decoration:none;font-family:'Cinzel',serif;transition:.3s;
        }
        .nav-links a:hover{color:#fff;text-shadow:0 0 10px rgba(255,215,0,.5)}
        header{display:flex;align-items:center;justify-content:space-between;margin-bottom:20px}
        .logo{display:flex;gap:12px;align-items:center}
        .logo .badge{background:linear-gradient(135deg,#ffd700,#ff4d00);padding:10px;border-radius:12px;}
        h1{font-size:22px;font-family:'Cinzel',serif;}
        .sub{color:#9fb6d9;font-size:13px}
        .grid{display:grid;grid-template-columns:1fr 360px;gap:22px}
        .card{background:rgba(255,255,255,0.03);padding:18px;border-radius:14px;box-shadow:0 8px 30px rgba(2,6,23,.6);}
        .events{display:grid;gap:12px}
        .event{display:flex;gap:12px;align-items:flex-start;padding:12px;border-radius:12px;border:1px solid rgba(255,255,255,0.03)}
        .event .meta{min-width:110px;font-size:13px;color:#bcd7ff}
        .event h3{font-size:16px;color:#fff;margin-bottom:6px}
        .pill{display:inline-block;padding:4px 8px;border-radius:999px;font-size:12px;background:rgba(255,255,255,0.03);color:#cfe3ff}
        form{display:flex;flex-direction:column;gap:10px}
        label{font-size:13px;color:#a9c4e9}
        input,select{background:rgba(255,255,255,0.02);border:1px solid rgba(255,255,255,0.04);padding:10px;border-radius:8px;color:#e6eef8}
    .input-error{border:2px solid #ffdede;background:rgba(255,0,0,0.07);}
        button{background:linear-gradient(90deg,#ffd700,#ff4d00);color:#000;font-family:'Cinzel',serif;border:none;padding:10px;border-radius:10px;cursor:pointer;transition:.3s}
        button:hover{transform:scale(1.02);box-shadow:0 4px 18px rgba(255,215,0,.4)}
        footer{margin-top:20px;color:#ffd700;font-size:13px;text-align:center;border-top:1px solid rgba(255,215,0,0.1)}
        @media(max-width:900px){.grid{grid-template-columns:1fr}.container{padding:16px}}
    </style>
</head>
<body>
<nav>
  <div class="nav-container">
    <a href="index.php" class="nav-logo">Potter Week</a>
    <div class="nav-links">
      <a href="index.php">Início</a>
      <a href="inscricoes.php">Programação</a>
    </div>
  </div>
</nav>

<div class="container">
<header>
  <div class="logo">
    <div class="badge">⚡</div>
    <div>
      <h1>Potter Week - IFPB (Campus Santa Luzia)</h1>
      <div class="sub">Semana temática integrando ciência, cultura e tecnologia</div>
    </div>
  </div>
</header>

<div class="grid">
  <main>
    <div class="card">
      <h2 style="font-family:'Cinzel',serif;margin-bottom:10px;">Programação</h2>
      <div class="events">
        <?php foreach ($events as $ev):
          $dt = DateTime::createFromFormat('Y-m-d H:i', $ev['time']);
          $dateStr = $dt ? $dt->format('d/m/Y H:i') : $ev['time'];
        ?>
        <article class="event" data-house="<?= $ev['house'] ?>">
          <div class="meta">
            <div class="pill"><?= htmlspecialchars($ev['house']) ?></div>
            <div style="margin-top:8px;font-weight:600"><?= $dateStr ?></div>
          </div>
          <div style="flex:1">
            <h3><?= htmlspecialchars($ev['title']) ?></h3>
            <div style="color:#9fb6d9;font-size:14px;margin-bottom:6px">Palestrante: <?= htmlspecialchars($ev['speaker']) ?></div>
            <div style="color:#bcd7ff;font-size:14px"><?= htmlspecialchars($ev['desc']) ?></div>
          </div>
          <div style="display:flex;flex-direction:column;gap:8px;align-items:flex-end">
            <button onclick="selectEvent(<?= $ev['id'] ?>, '<?= htmlspecialchars(addslashes($ev['title'])) ?>')">Inscrever</button>
            <div class="pill" style="background:rgba(255,255,255,0.02)">ID: <?= $ev['id'] ?></div>
          </div>
        </article>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="card" style="margin-top:16px">
      <h3>Inscrições realizadas</h3>
      <?php if (!empty($_SESSION['registrations'])): ?>
        <?php foreach ($_SESSION['registrations'] as $r): ?>
          <div class="event">
            <div>
              <strong><?= htmlspecialchars($r['name']) ?></strong> — <small><?= htmlspecialchars($r['email']) ?></small><br>
              <span class="sub">Casa: <?= htmlspecialchars($r['house']) ?> · Evento: <?= htmlspecialchars($r['event']) ?></span>
            </div>
            <div style="font-size:12px;color:#8eaee0"><?= htmlspecialchars($r['time']) ?></div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p class="sub">Nenhuma inscrição registrada ainda.</p>
      <?php endif; ?>
    </div>
  </main>

  <aside>
    <div class="card">
      <h2 style="font-family:'Cinzel',serif;">Inscreva-se</h2>
      <?php if (!empty($errors)): ?>
        <div style="background:#3a1f4a;padding:10px;border-radius:8px;margin-bottom:8px;color:#ffdede">
          <strong>Erros:</strong>
          <ul><?php foreach ($errors as $err): ?><li><?= htmlspecialchars($err) ?></li><?php endforeach; ?></ul>
        </div>
      <?php endif; ?>
      <?php if ($success): ?>
        <div style="background:#153b2f;padding:10px;border-radius:8px;margin-bottom:8px;color:#cafecc"><?= $success ?></div>
      <?php endif; ?>
      <form method="post" id="regForm" onsubmit="return validateForm()">
          <label for="name">Nome</label>
          <input type="text" name="name" id="name" required class="<?= in_array('O nome é obrigatório.', $errors) ? 'input-error' : '' ?>">
          <label for="email">Email</label>
          <input type="email" name="email" id="email" required class="<?= in_array('E-mail inválido.', $errors) ? 'input-error' : '' ?>">
          <label for="house">Casa</label>
          <select name="house" id="house" required class="<?= in_array('Selecione uma casa.', $errors) ? 'input-error' : '' ?>">
            <option value="">-- selecione --</option>
            <?php foreach ($houses as $h): ?>
              <option value="<?= $h ?>" <?= (isset($house) && $house === $h) ? 'selected' : '' ?>><?= $h ?></option>
            <?php endforeach; ?>
          </select>
          <label for="event_id">Evento</label>
          <select name="event_id" id="event_id" required class="<?= in_array('Evento selecionado inválido.', $errors) ? 'input-error' : '' ?>">
            <option value="">-- selecione --</option>
            <?php foreach ($events as $ev): ?>
              <option value="<?= $ev['id'] ?>" <?= (isset($event_id) && $event_id == $ev['id']) ? 'selected' : '' ?>><?= htmlspecialchars($ev['title']) ?> (<?= htmlspecialchars($ev['house']) ?>)</option>
            <?php endforeach; ?>
          </select>
          <button type="submit">Enviar inscrição</button>
        </form>
    </div>
  </aside>
</div>

<footer>
  &copy; 2025 IFPB - Campus Santa Luzia • Potter Week • Projeto individual para avaliação da disciplina Web II ✨
</footer>
</div>

<script>
function selectEvent(id, title){
  document.getElementById('event_id').value=id;
  document.getElementById('name').focus();
}
function validateForm(){
  const email=document.getElementById('email').value;
  if(!email.includes('@')){alert('Digite um e-mail válido.');return false;}
  return true;
}
</script>
</body>
</html>
