<?php

function callOpenAI($message) {
    $openai_endpoint = "https://api.openai.com/v1/chat/completions";
    $apiKeys = "";

    $data = [
        'model' => 'gpt-3.5-turbo',
        'messages' => [
            ['role' => 'system', 'content' => 'Tu es un assistant utile.'],
            ['role' => 'user', 'content' => $message]
        ],
        // 'max_tokens' => 100,
        'temperature' => 0.7
    ];

    $headers = [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $apiKeys
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $openai_endpoint);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

    // curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false) -- On peut désactiver la vérification SSL juste pour tester
    // Ou dans ini curl.cainfo="C:\chemin\vers\cacert.pem"
    curl_setopt($ch, CURLOPT_CAINFO, __DIR__ . '/cacert.pem');

    $response = curl_exec($ch);
    if ($response === false) {
        $error = curl_error($ch);
        curl_close($ch);
        throw new Exception("Erreur cURL : $error");
    }
    curl_close($ch);
    return $response;
}

if(isset($_POST['message'])) {
    $message = $_POST['message'];
    $response = callOpenAI($message);
    $data = json_decode($response, true);
      if (isset($data['choices'][0]['message']['content'])) {
        echo "<p>" . htmlspecialchars($data['choices'][0]['message']['content']) . "</p>";
    } else {
        echo "<p>Erreur dans la réponse de l'API :</p>";
        echo "<pre>" . print_r($data, true) . "</pre>";
    }
}
?>

<div class="container">
    <h2 class="display-6">Discutez avec chatgpt - Open AI </h2>
    <form method="post">
        <input type="text" name="message" class="form-control mb-3" placeholder="Entrez un message..." required>
        <button type="submit" class="btn btn-primary">Envoyer</button>
    </form>
</div>