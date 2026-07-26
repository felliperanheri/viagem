<?php
require_once __DIR__ . '/auth.php';

if (is_logged_in()) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $_POST['user'] ?? '';
    $pass = $_POST['pass'] ?? '';
    if (hash_equals(SITE_USER, $user) && hash_equals(SITE_PASSWORD, $pass)) {
        session_regenerate_id(true);
        $_SESSION['logged_in'] = true;
        header('Location: index.php');
        exit;
    }
    $error = 'Usuário ou senha incorretos.';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#0E2436">
<title>Login · Roteiro</title>
<style>
  :root{
    --paper:#F4F6F8; --card:#FFFFFF; --ink:#0E2436; --ink-soft:#4A5A6A;
    --line:#DCE3EA; --teal:#0E8A6B; --red:#C0432E; --red-soft:#F7E1DC;
    --sans:system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;
    --mono:ui-monospace,"SF Mono",Menlo,Consolas,monospace;
  }
  *{box-sizing:border-box}
  html,body{margin:0;padding:0;height:100%}
  body{
    font-family:var(--sans); background:var(--ink); color:var(--ink);
    display:flex; align-items:center; justify-content:center; min-height:100vh;
    padding:20px;
  }
  .box{background:var(--card);border-radius:16px;padding:28px 24px;width:100%;max-width:360px;
    box-shadow:0 8px 32px rgba(0,0,0,.3)}
  .box h1{margin:0 0 4px;font-size:19px;font-weight:800;color:var(--ink)}
  .box p{margin:0 0 20px;font-size:13px;color:var(--ink-soft)}
  .field{margin-bottom:14px}
  .field label{display:block;font-size:11px;font-weight:700;color:var(--ink-soft);
    margin-bottom:5px;font-family:var(--mono);letter-spacing:.08em;text-transform:uppercase}
  .field input{width:100%;padding:11px 12px;border:1px solid var(--line);border-radius:8px;
    font-size:15px;color:var(--ink);background:var(--paper);outline:none}
  .field input:focus{border-color:var(--teal);background:#fff}
  .btn{width:100%;padding:12px;background:var(--teal);color:#fff;border:none;border-radius:10px;
    font-size:15px;font-weight:700;cursor:pointer;margin-top:6px}
  .err{color:var(--red);background:var(--red-soft);border-radius:8px;padding:9px 12px;
    font-size:13px;margin-bottom:14px}
</style>
</head>
<body>
  <div class="box">
    <h1>Roteiro da Viagem</h1>
    <p>Faça login para acessar</p>
    <?php if ($error): ?>
      <div class="err"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>
    <form method="post">
      <div class="field">
        <label>Usuário</label>
        <input type="text" name="user" autocomplete="username" autofocus required>
      </div>
      <div class="field">
        <label>Senha</label>
        <input type="password" name="pass" autocomplete="current-password" required>
      </div>
      <button class="btn" type="submit">Entrar</button>
    </form>
  </div>
</body>
</html>
