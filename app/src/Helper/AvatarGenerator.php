<?php

    namespace App\Helper;

    class AvatarGenerator {

    private $width;
    private $height;
    private $image;
    private $backgroundColor;
    private $textColor;
    private $font;

    // Constructeur qui initialise les dimensions de l'avatar et les couleurs
    public function __construct($width = 200, $height = 200) {
        $this->width = $width;
        $this->height = $height;
        $this->backgroundColor = [rand(100, 255), rand(100, 255), rand(100, 255)];
        $this->textColor = [255, 255, 255]; // Couleur blanche pour le texte
        $this->font = 'Fira.ttf'; // Police à utiliser pour le texte (ajoutez une police TTF dans le même dossier ou spécifiez un chemin valide)
    }

    // Créer un avatar avec des formes et des lettres
    public function generateAvatar($text = '') {
        // Créer l'image vide avec les dimensions spécifiées
        $this->image = imagecreatetruecolor($this->width, $this->height);

        // Définir la couleur de fond
        $bgColor = imagecolorallocate($this->image, $this->backgroundColor[0], $this->backgroundColor[1], $this->backgroundColor[2]);
        imagefill($this->image, 0, 0, $bgColor);

        // Ajouter un cercle pour l'avatar
        $circleColor = imagecolorallocate($this->image, rand(0, 255), rand(0, 255), rand(0, 255));
        imagefilledellipse($this->image, $this->width / 2, $this->height / 2, $this->width * 0.8, $this->height * 0.8, $circleColor);

        // Ajouter du texte (les initiales ou un texte personnalisé)
        if ($text == '') {
            $text = 'A'; // Par défaut, utiliser la lettre 'A'
        }
        $this->addText($text);

        // Retourner l'image générée
        return $this->image;
    }

    // Ajouter du texte (initiales ou texte personnalisé)
    private function addText($text) {
        // Calculer la taille du texte
        $fontSize = 30;
        $box = imagettfbbox($fontSize, 0, $this->font, $text);
        $textWidth = $box[2] - $box[0];
        $textHeight = $box[1] - $box[7];

        // Calculer la position pour centrer le texte
        $x = ($this->width - $textWidth) / 2;
        $y = ($this->height + $textHeight) / 2;

        // Ajouter le texte avec la couleur spécifiée
        $textColor = imagecolorallocate($this->image, $this->textColor[0], $this->textColor[1], $this->textColor[2]);
        imagettftext($this->image, $fontSize, 0, $x, $y, $textColor, $this->font, $text);
    }

    // Sauvegarder l'avatar sous forme de fichier image
    public function saveAvatar($filename) {
        imagepng($this->image, $filename);
        imagedestroy($this->image);
    }

    // Afficher l'avatar directement dans le navigateur
    public function displayAvatar() {
        header('Content-Type: image/png');
        imagepng($this->image);
        imagedestroy($this->image);
    }
    }

    /*
    
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['username'])) {
    $username = $_POST['username'];
    $avatarGenerator = new AvatarGenerator();
    $avatarText = strtoupper(substr($username, 0, 2)); // Prendre les 2 premières lettres du nom d'utilisateur pour les initiales
    $avatar = $avatarGenerator->generateAvatar($avatarText);
    
    // Sauvegarder l'avatar dans un fichier
    $filePath = 'avatars/' . md5($username) . '.png';
    $avatarGenerator->saveAvatar($filePath);
    echo "Avatar généré et sauvegardé : <img src='$filePath' />";
} else {
    echo '
    <form method="POST">
        <label for="username">Nom d\'utilisateur :</label>
        <input type="text" name="username" id="username" required>
        <input type="submit" value="Générer Avatar">
    </form>';
}



function generateAvatar($name) {
  $image = imagecreate(200, 200);
  $bgColor = imagecolorallocate($image, 0, 0, 255);
  $textColor = imagecolorallocate($image, 255, 255, 255);
  imagefill($image, 0, 0, $bgColor);
  imagestring($image, 5, 50, 80, strtoupper($name[0]), $textColor);
  header('Content-Type: image/png');
  imagepng($image);
  imagedestroy($image);
}
    */