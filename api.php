<?php
// Inclui as classes POO
require_once 'Database.php'; 
require_once 'GalleryManager.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *'); 
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, X-Requested-With');

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$response = ['success' => false, 'data' => null, 'error' => ''];

try {
    // Instancia a conexão e o gerenciador
    $db = new Database();
    $manager = new GalleryManager($db);
    
    if ($method === 'GET') {
        // Rota: GET /api.php -> Lista todas as imagens
        $images = $manager->getImages();
        $response['success'] = true;
        $response['data'] = $images;
        
    } elseif ($method === 'POST') {
        // Rota: POST /api.php -> Upload e inserção de metadados
        
        $title = $_POST['title'] ?? '';
        $description = $_POST['description'] ?? '';
        
        if (empty($title) || empty($_FILES['image_file'])) {
            throw new Exception("Título e arquivo de imagem são obrigatórios.");
        }

        // Delega o upload e a inserção ao Manager
        $newImage = $manager->uploadImage($_FILES['image_file'], $title, $description);
        
        $response['success'] = true;
        $response['data'] = $newImage;

    } elseif ($method === 'OPTIONS') {
        http_response_code(200);
        exit();
    } else {
        http_response_code(405);
        throw new Exception("Método HTTP $method não permitido.");
    }

} catch (Exception $e) {
    if (http_response_code() === 200) {
        http_response_code(400); 
    }
    $response['error'] = "ERRO: " . $e->getMessage();
}

echo json_encode($response);
