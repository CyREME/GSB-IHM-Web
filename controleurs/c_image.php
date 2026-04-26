<?php
// On vide tout tampon de sortie pour éviter des caractères parasites
ob_clean();

if (!isset($_SESSION['id'])) {
    header("HTTP/1.1 403 Forbidden");
    exit();
}

if (!isset($_GET['nom'])) {
    header("HTTP/1.1 400 Bad Request");
    exit();
}

// Chemin absolu par rapport à index.php
$file = 'uploads/' . basename($_GET['nom']);

if (file_exists($file)) {
    $type = mime_content_type($file);
    header('Content-Type: ' . $type);
    header('Content-Length: ' . filesize($file));
    readfile($file);
    exit();
} else {
    header("HTTP/1.1 404 Not Found");
    exit();
}