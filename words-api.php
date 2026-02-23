<?php
require 'vendor/autoload.php';

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

header('Content-Type: application/json');

$rapidapi_host = 'wordsapiv1.p.rapidapi.com';
$rapidapi_key = trim(file_get_contents('/etc/wordsapi_key.txt'));

$client = new Client();

if (isset($_POST['word'])) {
    $word = trim($_POST['word']);

    try {
        $response = $client->request('GET', "https://$rapidapi_host/words/$word/synonyms", [
            'headers' => [
                'X-RapidAPI-Host' => $rapidapi_host,
                'X-RapidAPI-Key' => $rapidapi_key
            ]
        ]);

        // Check the response status
        if ($response->getStatusCode() == 200) {
            $data = json_decode($response->getBody(), true);
            echo json_encode($data);
        } else {
            echo json_encode(['error' => 'Error fetching synonyms.']);
        }
    } catch (RequestException $e) {
        echo json_encode(['error' => $e->getMessage()]);
    }
} else {
    echo json_encode(['error' => 'No word provided.']);
}
?>