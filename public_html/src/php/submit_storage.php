<?php
require_once __DIR__ . '/config.php';

function storeSubmission($data) {
    $storageType = defined('CONTACT_STORAGE') ? CONTACT_STORAGE : 'sqlite';
    $dbPath = defined('DB_PATH') ? DB_PATH : dirname(__DIR__, 2) . '/data/submissions.sqlite';

    // Ensure data directory exists
    $dataDir = dirname($dbPath);
    if (!is_dir($dataDir)) {
        if (!mkdir($dataDir, 0755, true)) {
            error_log("Failed to create data directory: $dataDir");
            return false;
        }
    }

    if ($storageType === 'sqlite') {
        try {
            $pdo = new PDO('sqlite:' . $dbPath);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Create table if not exists
            $pdo->exec("CREATE TABLE IF NOT EXISTS submissions (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                date TEXT,
                ip TEXT,
                name TEXT,
                email TEXT,
                company TEXT,
                role TEXT,
                message TEXT,
                consent TEXT
            )");

            // Prepare and execute statement
            $stmt = $pdo->prepare("INSERT INTO submissions (date, ip, name, email, company, role, message, consent) VALUES (:date, :ip, :name, :email, :company, :role, :message, :consent)");
            $stmt->execute([
                ':date' => $data['date'],
                ':ip' => $data['ip'],
                ':name' => $data['name'],
                ':email' => $data['email'],
                ':company' => $data['company'],
                ':role' => $data['role'],
                ':message' => $data['message'],
                ':consent' => $data['consent']
            ]);

            return true;
        } catch (PDOException $e) {
            error_log('Database error: ' . $e->getMessage());
            return false;
        }
    } else if ($storageType === 'file') {
        $filePath = dirname($dbPath) . '/submissions.json';
        $currentData = [];

        if (file_exists($filePath)) {
            $json = file_get_contents($filePath);
            if ($json) {
                $currentData = json_decode($json, true) ?: [];
            }
        }

        $currentData[] = $data;

        if (file_put_contents($filePath, json_encode($currentData, JSON_PRETTY_PRINT)) !== false) {
             // Restrict permissions on the file
             chmod($filePath, 0600);
             return true;
        } else {
             error_log("Failed to write submission to file: $filePath");
             return false;
        }
    } else {
         error_log("Unknown storage type: $storageType");
         return false;
    }
}
