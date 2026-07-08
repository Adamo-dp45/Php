<?php

use App\Security\TokenCsrf;
?>

<form action="" method="post" enctype="multipart/form-data">
    <?= TokenCsrf::getFormField() ?>
    <?= $form->input('text', 'name', 'Titre', ['required' => '']) ?>
    <?= $form->input('text', 'slug', 'URL', ['required' => '']) ?>
    <div class="row">
        <div class="col-md-8">
            <?= $form->file('image', 'Image à la une'); ?> 
        </div>
        <div class="col-md-4">
        <?php if($post->getImage()): ?>
            <img src="<?= $post->getImageURL('small') ?>" style="width: 100%;" alt="">
        <?php endif; ?>
        </div>
    </div>
    <?= $form->select('categories_ids', 'Categories', $categories, [
        'multiple' => true
    ]); ?> 
    <?= $form->textarea('content', 'Contenu'); ?>
    <?= $form->input('text', 'created_at', 'Date', ['required' => '']) ?>

    <!--
        <input
            type="file"
            multiple
            name="files[]"
            label="Drop files here or click to upload."
            help="Upload files here and they won't be sent immediately"
            is="drop-files"
        />
    -->

    <button type="submit" class="btn btn-primary">
        <?php if($post->getID() !== null): ?>
            Modifier
        <?php else: ?>
            Créer
        <?php endif; ?>
    </button>
</form>

<!--
    <label for="video">Vidéo du Produit :</label>
    <input type="file" id="video" name="video" accept="video/*" required>

    if (!empty($_FILES['video']['name'])) {
        $video = $_FILES['video'];
        $allowedTypes = ['video/mp4', 'video/webm', 'video/ogg'];
        if (!in_array($video['type'], $allowedTypes)) {
            die("Type de fichier non autorisé. Formats autorisés : MP4, WEBM, OGG.");
        }
        $uploadDir = 'uploads/videos/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        $videoName = uniqid() . '-' . basename($video['name']);
        $uploadPath = $uploadDir . $videoName;
        if (!move_uploaded_file($video['tmp_name'], $uploadPath)) {
            die("Erreur lors de l'upload de la vidéo.");
        }
    } else {
        $uploadPath = null;
    }

    <php if ($product['video_path']): ?>
        <video controls width="320">
            <source src="<= htmlspecialchars($product['video_path']) ?>" type="video/mp4">
            Votre navigateur ne supporte pas la lecture de vidéo.
        </video>
    <=php else: ?>
        <p>Aucune vidéo disponible.</p>
    <php endif; ?>

    - Limiter la taille des fichiers
    ```ini
    upload_max_filesize = 50M
    post_max_size = 50M
    ```
-->