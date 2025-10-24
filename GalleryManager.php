<?php
// Certifique-se de incluir a classe Database
require_once 'Database.php'; 

class GalleryManager {
    private PDO $pdo;
    private const UPLOADS_DIR = __DIR__ . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR;
    private const UPLOADS_URL_PREFIX = '/src/uploads/'; 

    public function __construct(Database $db) {
        $this->pdo = $db->getConnection();
        $this->checkUploadsDir();
    }
    
    /**
     * Garante que o diretório de uploads exista.
     */
    private function checkUploadsDir(): void {
        if (!is_dir(self::UPLOADS_DIR)) {
            if (!mkdir(self::UPLOADS_DIR, 0777, true)) {
                throw new Exception("Falha ao criar o diretório de uploads. Verifique as permissões!");
            }
        }
    }

    /**
     * Processa o upload da imagem e insere os metadados no banco.
     * @param array $file Array do $_FILES.
     * @param string $title Título da imagem.
     * @param string $description Descrição da imagem.
     * @return array Dados da imagem inserida.
     */
    public function uploadImage(array $file, string $title, string $description): array {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new Exception("Erro de upload: Código " . $file['error']);
        }
        
        $mimeType = mime_content_type($file['tmp_name']);
        if (!in_array($mimeType, ['image/jpeg', 'image/png', 'image/gif'])) {
             throw new Exception("Tipo de arquivo não permitido. Apenas JPG, PNG e GIF.");
        }
        
        // Gera nome único para o arquivo
        $fileExt = pathinfo($file['name'], PATHINFO_EXTENSION);
        $fileName = uniqid('img_', true) . '.' . $fileExt;
        $filePath = self::UPLOADS_DIR . $fileName;
        
        // 1. Salva o arquivo no servidor
        if (!move_uploaded_file($file['tmp_name'], $filePath)) {
            throw new Exception("Falha ao salvar o arquivo. Permissões de escrita necessárias.");
        }
        
        $urlPath = self::UPLOADS_URL_PREFIX . $fileName;

        // 2. Insere os metadados no banco de dados
        $stmt = $this->pdo->prepare(
            "INSERT INTO images (title, description, file_path) VALUES (:title, :description, :path)"
        );
        $stmt->execute([
            ':title' => $title,
            ':description' => $description,
            ':path' => $urlPath
        ]);
        
        $lastId = $this->pdo->lastInsertId();

        return [
            'id' => $lastId,
            'title' => $title,
            'description' => $description,
            'file_path' => $urlPath
        ];
    }
    
    /**
     * Obtém todas as imagens da galeria.
     * @return array Lista de imagens com seus metadados.
     */
    public function getImages(): array {
        $stmt = $this->pdo->query("SELECT * FROM images ORDER BY uploaded_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC); // PDO::FETCH_ASSOC retorna array associativo
    }
}
