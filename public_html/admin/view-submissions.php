<?php
require_once __DIR__ . '/../src/php/config.php';
require_once __DIR__ . '/../src/php/template_helpers.php';

// Authentication
$token = $_GET['token'] ?? '';

if (!defined('ADMIN_TOKEN') || empty(ADMIN_TOKEN) || $token !== ADMIN_TOKEN) {
    http_response_code(403);
    die('Forbidden. Invalid or missing token.');
}

$storageType = defined('CONTACT_STORAGE') ? CONTACT_STORAGE : 'sqlite';
$dbPath = defined('DB_PATH') ? DB_PATH : dirname(__DIR__) . '/data/submissions.sqlite';

$submissions = [];

if ($storageType === 'sqlite') {
    if (file_exists($dbPath)) {
        try {
            $pdo = new PDO('sqlite:' . $dbPath);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Check if table exists
            $result = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='submissions'");
            if ($result->fetch()) {
                 $stmt = $pdo->query("SELECT * FROM submissions ORDER BY id DESC");
                 $submissions = $stmt->fetchAll(PDO::FETCH_ASSOC);
            }
        } catch (PDOException $e) {
             $error = "Database Error: " . $e->getMessage();
        }
    } else {
         $error = "Database file not found at: " . htmlspecialchars($dbPath);
    }
} else if ($storageType === 'file') {
     $filePath = dirname($dbPath) . '/submissions.json';
     if (file_exists($filePath)) {
          $json = file_get_contents($filePath);
          if ($json) {
               $submissions = json_decode($json, true) ?: [];
               // Sort newest first
               usort($submissions, function($a, $b) {
                   return strtotime($b['date']) - strtotime($a['date']);
               });
          }
     } else {
          $error = "JSON file not found at: " . htmlspecialchars($filePath);
     }
} else {
     $error = "Unknown storage type: " . htmlspecialchars($storageType);
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - View Submissions | Astroyds</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', system-ui, sans-serif; background: #f3f4f6; color: #111827; }
    </style>
</head>
<body class="p-8">
    <div class="max-w-6xl mx-auto">
        <h1 class="text-3xl font-bold mb-8 font-serif">Contact Form Submissions</h1>

        <?php if (isset($error)): ?>
             <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6" role="alert">
                  <strong class="font-bold">Error!</strong>
                  <span class="block sm:inline"><?= htmlspecialchars($error) ?></span>
             </div>
        <?php endif; ?>

        <?php if (empty($submissions) && !isset($error)): ?>
             <div class="bg-white p-8 rounded-lg shadow-sm text-center text-gray-500">
                  No submissions found.
             </div>
        <?php else: ?>
             <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                  <table class="min-w-full divide-y divide-gray-200">
                       <thead class="bg-gray-50">
                            <tr>
                                 <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                 <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                 <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contact</th>
                                 <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Message</th>
                                 <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">IP / Consent</th>
                            </tr>
                       </thead>
                       <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($submissions as $sub): ?>
                                 <tr>
                                      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                           <?= htmlspecialchars($sub['date'] ?? 'N/A') ?>
                                      </td>
                                      <td class="px-6 py-4 whitespace-nowrap">
                                           <div class="text-sm font-medium text-gray-900"><?= htmlspecialchars($sub['name'] ?? 'N/A') ?></div>
                                           <div class="text-sm text-gray-500"><?= htmlspecialchars($sub['company'] ?? '') ?> - <?= htmlspecialchars($sub['role'] ?? '') ?></div>
                                      </td>
                                      <td class="px-6 py-4 whitespace-nowrap">
                                           <div class="text-sm text-gray-900"><a href="mailto:<?= htmlspecialchars($sub['email'] ?? '') ?>" class="text-blue-600 hover:underline"><?= htmlspecialchars($sub['email'] ?? 'N/A') ?></a></div>
                                      </td>
                                      <td class="px-6 py-4">
                                           <div class="text-sm text-gray-900 max-w-md break-words">
                                                <?= nl2br(htmlspecialchars($sub['message'] ?? 'N/A')) ?>
                                           </div>
                                      </td>
                                      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                           <div class="text-xs">IP: <?= htmlspecialchars($sub['ip'] ?? 'N/A') ?></div>
                                           <div class="text-xs">Consent: <?= htmlspecialchars($sub['consent'] ?? 'N/A') ?></div>
                                      </td>
                                 </tr>
                            <?php endforeach; ?>
                       </tbody>
                  </table>
             </div>
        <?php endif; ?>
    </div>
</body>
</html>
