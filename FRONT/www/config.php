<?php
/**
 * Configuration de connexion à l'API
 */

// Variables d'environnement
$api_host = getenv('API_HOST') ?: 'localhost';
$api_port = getenv('API_PORT') ?: '5000';
$api_protocol = getenv('API_PROTOCOL') ?: 'http';

// URL de base de l'API
define('API_URL', "{$api_protocol}://{$api_host}:{$api_port}");

/**
 * Fonction pour effectuer des requêtes à l'API
 */
function call_api($endpoint) {
    $url = API_URL . $endpoint;
    
    // Initialiser cURL
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    if ($error) {
        return [
            'success' => false,
            'error' => "Erreur de connexion: $error",
            'data' => null
        ];
    }
    
    $data = json_decode($response, true);
    
    return [
        'success' => $http_code === 200,
        'http_code' => $http_code,
        'error' => $http_code !== 200 ? 'Erreur API' : null,
        'data' => $data
    ];
}

/**
 * Fonction pour ajouter un élément
 */
function add_item($name, $description = '') {
    $url = API_URL . '/items';
    
    $data = json_encode([
        'name' => $name,
        'description' => $description
    ]);
    
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    if ($error) {
        return [
            'success' => false,
            'error' => "Erreur de connexion: $error"
        ];
    }
    
    $result = json_decode($response, true);
    
    return [
        'success' => in_array($http_code, [200, 201]),
        'http_code' => $http_code,
        'data' => $result
    ];
}
