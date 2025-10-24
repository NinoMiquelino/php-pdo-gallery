<?php

class Database {
    private string $dbFile = __DIR__ . '/gallery.sqlite';
    private PDO $pdo;

    public function __construct() {
        try {
            // Cria a conexão PDO
            // SQLite é ideal para desenvolvimento local (banco de dados em arquivo)
            $this->pdo = new PDO("sqlite:" . $this->dbFile);
            
            // Configura o PDO para lançar exceções em caso de erro
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Garante que o banco e a tabela existam
            $this->initialize();
            
        } catch (PDOException $e) {
            die("Erro de conexão com o banco de dados: " . $e->getMessage());
        }
    }

    /**
     * Garante que a tabela 'images' exista.
     */
    private function initialize(): void {
        $sql = "CREATE TABLE IF NOT EXISTS images (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL,
            description TEXT,
            file_path TEXT NOT NULL,
            uploaded_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )";
        $this->pdo->exec($sql);
    }
    
    /**
     * Retorna a instância PDO para ser usada por outras classes.
     * @return PDO
     */
    public function getConnection(): PDO {
        return $this->pdo;
    }
}
