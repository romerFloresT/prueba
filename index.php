<?php
header('Content-Type: application/json');

$path = isset($_GET['path']) ? $_GET['path'] : 'comandos.json';
$url = "https://energia-remota-default-rtdb.firebaseio.com/" . $path;

// Crear un contexto con User-Agent de navegador real
$opts = [
    'http' => [
        'method' => 'GET',
        'header' => "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36\r\n"
    ]
];
$context = stream_context_create($opts);
$response = file_get_contents($url, false, $context);

if ($response === false) {
    echo json_encode(['error' => 'Error al conectar con Firebase']);
} else {
    echo $response;
}
?>
