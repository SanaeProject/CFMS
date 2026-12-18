<?php


//TODO: 入出力構造を定義する
/**
 * POST /admin/finish_user
 * 入力: {"token":"10文字の固定トークン","csrf_token":"CSRFトークン"}
 * 出力: {"success":true/false,"finishedAt":"ISO 8601形式の終了時刻、またはnull","message":"結果メッセージ"}
 */


//SECTION: 共通 - 入力の取得
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: " . getenv("APP_URL"));
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Credentials: true");


if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST, OPTIONS');
    echo json_encode(["success" => false, "message" => "POSTメソッドを使用してください。", "data" => []], JSON_UNESCAPED_UNICODE);
    exit;
}


require_once $_SERVER['DOCUMENT_ROOT'] . '/vendor/autoload.php';


$rawData = file_get_contents('php://input');
$data = json_decode($rawData, true);


if ($data === null) {
    echo json_encode([
        "success" => false,
        "message" => "JSONのデコードに失敗しました。",
        "data" => []
    ]);
    exit;
}
//!SECTION


//SECTION: 入力のバリデーション
//TODO: 必要なパラメータのバリデーションを行う
$token = $data['token'] ?? null;
$csrfToken = $data['csrf_token'] ?? null;
$sessionCsrfToken = new Lib\CSRFToken();

if (!is_string($token) || strlen($token) !== 10 || !is_string($csrfToken) || $csrfToken === '') {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "finishedAt" => null,
        "message" => "必要なパラメータが不足しているか、tokenが10文字ではありません。"
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

if (!$sessionCsrfToken->validateToken($csrfToken)) {
    http_response_code(403);
    echo json_encode([
        "success" => false,
        "finishedAt" => null,
        "message" => "CSRFトークンが無効です。"
    ], JSON_UNESCAPED_UNICODE);
    exit;
}
//!SECTION


//SECTION: 処理の実行
//TODO: 入力に基づく処理を実行する
$db = null;
$transactionStarted = false;
try {
    $session = new Lib\Session();
    $staffId = $session->get('staff_id');
    if (!is_int($staffId) && !(is_string($staffId) && ctype_digit($staffId))) {
        http_response_code(403);
        echo json_encode(["success" => false, "finishedAt" => null, "message" => "実行権限がありません。"], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $db = Lib\DB::connect();
    $staff = $db->exec('SELECT role FROM staff WHERE id = :id', ['id' => $staffId])->fetch(PDO::FETCH_ASSOC);
    if (!$staff || $staff['role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(["success" => false, "finishedAt" => null, "message" => "実行権限がありません。"], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $db->begin();
    $transactionStarted = true;
    $user = $db->exec('SELECT id, finished_at FROM users WHERE token = :token FOR UPDATE', ['token' => $token])->fetch(PDO::FETCH_ASSOC);
    if (!$user) {
        $db->rollback();
        $transactionStarted = false;
        http_response_code(404);
        echo json_encode(["success" => false, "finishedAt" => null, "message" => "対象ユーザーが存在しません。"], JSON_UNESCAPED_UNICODE);
        exit;
    }
    if ($user['finished_at'] !== null) {
        $db->rollback();
        $transactionStarted = false;
        http_response_code(409);
        echo json_encode(["success" => false, "finishedAt" => null, "message" => "対象ユーザーは既に終了しています。"], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $finishedAt = new DateTimeImmutable('now', new DateTimeZone('Asia/Tokyo'));
    $db->exec(
        'UPDATE users SET is_active = 0, finished_at = :finished_at WHERE id = :id',
        ['finished_at' => $finishedAt->format('Y-m-d H:i:s'), 'id' => $user['id']]
    );
    $db->commit();
    $transactionStarted = false;
    echo json_encode([
        "success" => true,
        "finishedAt" => $finishedAt->format(DateTimeInterface::ATOM),
        "message" => "ユーザーアカウントを終了しました。"
    ], JSON_UNESCAPED_UNICODE);
} catch (\Exception $e) {
    if ($transactionStarted && $db !== null) {
        try { $db->rollback(); } catch (\Exception $rollbackError) { error_log($rollbackError->getMessage()); }
    }
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "finishedAt" => null,
        "message" => "処理中にエラーが発生しました。"
    ], JSON_UNESCAPED_UNICODE);
}
//!SECTION
