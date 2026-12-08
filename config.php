<?php
/* PetStore — configuração, conexão com o banco e funções de apoio.
   Ajuste DB_PASS se o seu MySQL tiver senha (no XAMPP padrão é vazia). */

const DB_HOST = '127.0.0.1';
const DB_PORT = 3306;
const DB_NAME = 'petstore';
const DB_USER = 'root';
const DB_PASS = '';


const ADMIN_LIVRE = false;

/* Endereço do site, usado nos links enviados por e-mail (redefinição de senha).
   Sem barra no final. Ao publicar, troque pelo endereço real (ex.: https://www.seusite.com.br). */
const SITE_URL = 'http://localhost/PetStore_Projeto';

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO(
            'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER, DB_PASS,
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]
        );
    }
    return $pdo;
}

/* ---------- Sessão ---------- */
function sessao_iniciar(): void {
    if (session_status() === PHP_SESSION_ACTIVE) return;
    session_name('petstore_sid');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => !empty($_SERVER['HTTPS']),
    ]);
    session_start();
}

function usuario_atual(): ?array {
    return isset($_SESSION['usuario']) && is_array($_SESSION['usuario']) ? $_SESSION['usuario'] : null;
}

function logar_usuario(array $u): void {
    session_regenerate_id(true);
    $_SESSION['usuario'] = [
        'id'    => (int)$u['id'],
        'nome'  => $u['nome'],
        'email' => $u['email'],
        'tipo'  => $u['tipo'],
    ];
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

/* ---------- CSRF ---------- */
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}

function csrf_valido(): bool {
    $enviado = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($_POST['_csrf'] ?? '');
    return is_string($enviado) && $enviado !== '' && hash_equals(csrf_token(), $enviado);
}

/* ---------- Respostas JSON ---------- */
function json_out(array $dados, int $codigo = 200): void {
    http_response_code($codigo);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($dados, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function json_erro(string $mensagem, int $codigo = 400, array $extra = []): void {
    json_out(array_merge(['ok' => false, 'erro' => $mensagem], $extra), $codigo);
}

function json_entrada(): array {
    $bruto = file_get_contents('php://input');
    $dados = json_decode($bruto ?: '', true);
    return is_array($dados) ? $dados : [];
}

function exigir_metodo(string $metodo): void {
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== $metodo) {
        header('Allow: ' . $metodo);
        json_erro('Método não permitido.', 405);
    }
}

function mesma_origem(): bool {
    $origem = $_SERVER['HTTP_ORIGIN'] ?? '';
    if ($origem === '') return true; // navegadores só omitem em requisições do próprio site
    $host = parse_url($origem, PHP_URL_HOST);
    $porta = parse_url($origem, PHP_URL_PORT);
    $esperado = $_SERVER['HTTP_HOST'] ?? '';
    $recebido = $host . ($porta ? ':' . $porta : '');
    return strcasecmp($recebido, $esperado) === 0;
}

function erro_banco(Throwable $e): void {
    error_log('[PetStore] ' . $e->getMessage());
    json_erro('Não foi possível acessar o banco de dados. Confira se o MySQL está ligado e se o instalar.php já foi executado.', 500);
}

/* ---------- Utilidades ---------- */
function email_valido(string $e): bool {
    return strlen($e) <= 150 && filter_var($e, FILTER_VALIDATE_EMAIL) !== false;
}

/* Só permite redirecionar para páginas .php do próprio site */
function destino_seguro(?string $next): string {
    if ($next && preg_match('/^[A-Za-z0-9_-]+\.php$/', $next) && is_file(__DIR__ . '/' . $next)) return $next;
    return 'inicio.php';
}

function slugify(string $t): string {
    $t = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $t) ?: $t;
    $t = strtolower(preg_replace('/[^A-Za-z0-9]+/', '-', $t));
    return trim($t, '-');
}

function eh_admin_banco(): bool {
    $u = usuario_atual();
    if (!$u) return false;
    $st = db()->prepare("SELECT 1 FROM usuarios WHERE id = ? AND tipo = 'admin' AND ativo = 1");
    $st->execute([$u['id']]);
    return (bool)$st->fetchColumn();
}
