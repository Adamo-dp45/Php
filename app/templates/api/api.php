<?php

$curl = curl_init('');
curl_setopt_array($curl, [
    CURLOPT_CAINFO => __DIR__ . DIRECTORY_SEPARATOR . 'certificat.cer',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 1 // Nombre de second a attendre la reponse du serveur
]);

$data = curl_exec($curl);
if($data === false) {
    var_dump(curl_error($curl));
} else {
    if(curl_getinfo($curl, CURLINFO_HTTP_CODE) === 200) {
        $data = json_decode($data, true);
        echo 'il faut' . $data['main']['temp'] . '°C';
    }
}
curl_close($curl);

// --- POST --- //
$url = "https://api.example.com/submit";
$headers = [
    "Authorization: Bearer YOUR_API_KEY",
    "Content-Type: application/json"
];
$data = [
    'key1' => 'value1',
    'key2' => 'value2'
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
$response = curl_exec($ch);

if(curl_errno($ch)) {
    echo 'Erreur cURL: ' . curl_error($ch);
}
curl_close($ch);

$data = json_decode($response, true);