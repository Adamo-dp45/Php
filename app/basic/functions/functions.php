<?php

function checkbox (string $name, string $value, array $data): string {
    $attributes = '';
    if (isset($data[$name]) && in_array($value, $data[$name])) {
        $attributes .= 'checked';
    }
    return <<<HTML
    <input type="checkbox" name="{$name}[]" value="$value" $attributes>
HTML;
}

function radio (string $name, string $value, array $data): string {
    $attributes = '';
    if (isset($data[$name]) && $value === $data[$name]) {
        $attributes .= 'checked';
    }
    return <<<HTML
    <input type="radio" name="{$name}" value="$value" $attributes>
HTML;
}

function dump($variable) {
    echo '<pre>';
    var_dump($variable);
    echo '</pre>';
}

function select (string $name, $value, array $options): string {
    $html_option = [];
    foreach ($options as $k => $option) {
        $attributes = $k == $value ? 'selected' : '';
        $html_option[] = "<option value='$k' $attributes>$option</option>";
    }
    return "<select class='form-control' name='$name'>" . implode($html_option) . '</select>';
}

// -- Créneaux
function crenaux_html(array $crenaux) {
    if (empty($crenaux)) { // ou count($crenaux) === 0
        return 'Fermé';
    }
    $phrases = [];
    foreach ($crenaux as $crenau) {
        $phrases[] = " de <strong>{$crenau[0]}h</strong> à <strong>{$crenau[1]}</strong>";
    }
    return 'Ouvert' .implode(' et ', $phrases);
}

function in_crenaux(int $heure, array $crenaux): bool {
    foreach($crenaux as $crenau) {
        $debut = $crenau[0];
        $fin = $crenau[1];
        if($heure >= $debut && $heure < $fin) {
            return true;
        }
    }
    return false;
}

function est_connectee(): bool {
    if (session_status() === PHP_SESSION_NONE) { // Si la session n'existe pas il en crée une nouvel
        session_start();
    }
    return !empty($_SESSION['auth']);
}

function force_utilisateur_connecte(): void {
    if (!est_connectee()) {
        header('Location: /login.php');
        exit();
    }
}