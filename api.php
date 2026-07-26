<?php
require_once __DIR__ . '/config.php';

// --- Headers ---
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

// CORS para desenvolvimento local
$host = $_SERVER['HTTP_HOST'] ?? '';
if ($host === 'localhost' || str_starts_with($host, '127.') || str_starts_with($host, '192.168.')) {
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
}
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { exit; }

// --- Helpers ---
function ok($extra = []) {
    echo json_encode(array_merge(['ok' => true], $extra), JSON_UNESCAPED_UNICODE);
    exit;
}
function err($msg, $code = 400) {
    http_response_code($code);
    echo json_encode(['ok' => false, 'error' => $msg], JSON_UNESCAPED_UNICODE);
    exit;
}
function check_pw($pw) {
    if (!hash_equals(EDIT_PASSWORD, (string)$pw)) {
        err('Senha incorreta', 403);
    }
}
function safe_filename($name) {
    // Apenas alfanumericos, ponto, hifen, underscore
    return preg_match('/^[a-zA-Z0-9._-]+$/', $name);
}
function ensure_dir($path) {
    if (!is_dir($path)) {
        mkdir($path, 0755, true);
    }
}

// --- Action ---
$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {

    // ---- Carregar dados ----
    case 'load':
        if (!file_exists(DATA_FILE)) {
            err('Nenhum dado salvo no servidor ainda. Usando dados padrao.', 404);
        }
        header('Content-Type: application/json; charset=utf-8');
        readfile(DATA_FILE);
        exit;

    // ---- Salvar dados ----
    case 'save':
        $body = json_decode(file_get_contents('php://input'), true);
        if (!$body) err('Corpo JSON invalido');
        check_pw($body['password'] ?? '');

        $data = $body['data'] ?? null;
        if (!$data) err('Campo "data" ausente');

        ensure_dir(dirname(DATA_FILE));
        $json = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        if (file_put_contents(DATA_FILE, $json) === false) {
            err('Falha ao gravar arquivo de dados', 500);
        }
        ok(['message' => 'Dados salvos com sucesso']);

    // ---- Upload de arquivo ----
    case 'upload':
        check_pw($_POST['password'] ?? '');

        $f = $_FILES['file'] ?? null;
        if (!$f || $f['error'] !== UPLOAD_ERR_OK) {
            $codes = [1=>'muito grande (ini)',2=>'muito grande (form)',3=>'parcial',4=>'sem arquivo',6=>'sem tmp',7=>'escrita',8=>'extensao'];
            err('Erro no upload: ' . ($codes[$f['error'] ?? 4] ?? 'desconhecido'));
        }
        if ($f['size'] > MAX_FILE_SIZE) {
            err('Arquivo maior que ' . (MAX_FILE_SIZE / 1024 / 1024) . ' MB');
        }

        // Validar MIME real
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime  = $finfo->file($f['tmp_name']);
        if (!in_array($mime, ALLOWED_MIME, true)) {
            err('Tipo nao permitido: ' . $mime . '. Use PDF, JPG, PNG ou WEBP.');
        }

        // Extensao segura baseada em MIME
        $extMap = [
            'application/pdf' => 'pdf',
            'image/jpeg'      => 'jpg',
            'image/png'       => 'png',
            'image/webp'      => 'webp',
            'image/gif'       => 'gif',
        ];
        $ext = $extMap[$mime] ?? 'bin';

        // Nome seguro: uuid + nome original sanitizado
        $orig = preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($f['name']));
        $orig = substr($orig, 0, 60);
        $uuid = bin2hex(random_bytes(8));
        $filename = $uuid . '_' . $orig;

        // Garantir extensao correta
        if (!str_ends_with(strtolower($filename), '.' . $ext)) {
            $filename = preg_replace('/\.[^.]+$/', '', $filename) . '.' . $ext;
        }

        ensure_dir(UPLOAD_DIR);

        // Arquivo .htaccess de protecao na pasta de uploads (impede execucao de PHP)
        $htaccess = UPLOAD_DIR . '.htaccess';
        if (!file_exists($htaccess)) {
            file_put_contents($htaccess, "php_flag engine off\nOptions -ExecCGI\nAddType text/plain .php .phtml\n");
        }

        if (!move_uploaded_file($f['tmp_name'], UPLOAD_DIR . $filename)) {
            err('Falha ao mover arquivo enviado', 500);
        }

        ok(['filename' => $filename, 'url' => UPLOAD_URL . $filename]);

    // ---- Deletar arquivo ----
    case 'delete_file':
        $body = json_decode(file_get_contents('php://input'), true);
        check_pw($body['password'] ?? '');

        $filename = $body['filename'] ?? '';
        if (!safe_filename($filename)) err('Nome de arquivo invalido');

        $path = UPLOAD_DIR . $filename;
        if (!file_exists($path)) err('Arquivo nao encontrado', 404);

        unlink($path);
        ok(['message' => 'Arquivo removido']);

    // ---- Listar uploads (opcional, para diagnostico) ----
    case 'list_files':
        check_pw($_GET['password'] ?? '');
        $files = [];
        if (is_dir(UPLOAD_DIR)) {
            foreach (scandir(UPLOAD_DIR) as $f) {
                if ($f[0] === '.') continue;
                $files[] = ['name' => $f, 'size' => filesize(UPLOAD_DIR . $f)];
            }
        }
        ok(['files' => $files]);

    default:
        err('Acao desconhecida: ' . htmlspecialchars($action));
}
