<form action="" method="post">
    <?= $form->input('name', 'name', 'Titre'); ?> 
    <?= $form->input('slug', 'slug', 'URL'); ?> 
    <button type="submit" class="btn btn-primary">
        <?php if($category->getID() !== null): // Ici je peux aussi utiliser le getName ou autre get ?>
            Modifier
        <?php else: ?>
            Créer
        <?php endif; ?>
    </button>
</form>