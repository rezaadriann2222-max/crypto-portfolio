<?php
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
require_once __DIR__ . '/../models/Portfolio.php';

$portfolio = new Portfolio();
$method    = $_SERVER['REQUEST_METHOD'];
$id        = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$body = [];
if (in_array($method, ['POST','PUT'])) {
    $raw  = file_get_contents('php://input');
    $body = json_decode($raw, true) ?? $_POST;
}

switch ($method) {
    case 'GET':
        if ($id > 0) {
            $data = $portfolio->getById($id);
            echo json_encode($data ? ['success'=>true,'data'=>$data] : ['success'=>false,'message'=>'Tidak ditemukan.']);
        } else {
            echo json_encode(['success'=>true,'data'=>$portfolio->getAll(),'summary'=>$portfolio->getSummary()]);
        }
        break;
    case 'POST':
        $result = $portfolio->create(
            htmlspecialchars(strip_tags(trim($body['simbol_koin'] ?? '')), ENT_QUOTES, 'UTF-8'),
            (float)($body['jumlah_koin'] ?? 0),
            (int)($body['harga_beli'] ?? 0)
        );
        http_response_code($result['success'] ? 201 : 422);
        echo json_encode($result);
        break;
    case 'PUT':
        if ($id <= 0) { http_response_code(400); echo json_encode(['success'=>false,'message'=>'ID diperlukan.']); break; }
        $result = $portfolio->update(
            $id,
            htmlspecialchars(strip_tags(trim($body['simbol_koin'] ?? '')), ENT_QUOTES, 'UTF-8'),
            (float)($body['jumlah_koin'] ?? 0),
            (int)($body['harga_beli'] ?? 0)
        );
        http_response_code($result['success'] ? 200 : 422);
        echo json_encode($result);
        break;
    case 'DELETE':
        if ($id <= 0) { http_response_code(400); echo json_encode(['success'=>false,'message'=>'ID diperlukan.']); break; }
        $result = $portfolio->delete($id);
        http_response_code($result['success'] ? 200 : 404);
        echo json_encode($result);
        break;
    default:
        http_response_code(405);
        echo json_encode(['success'=>false,'message'=>'Method tidak diizinkan.']);
}
