<?php

function e(string $string) {
    return htmlentities($string);
}

// -- Dans composer.json pour pouvoir l'utiliser comme une fonction globale dans l'application