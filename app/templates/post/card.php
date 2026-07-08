<?php

$categories = [];
foreach($pos->getCategories() as $cat) {
    $url = $r->url('category', ['slug' => $cat->getSlug(), 'id' => $cat->getID()]);
    $categories[] = <<<HTML
        <a href="{$url}">{$cat->getName()}</a>
HTML;
}
?>

<div class="card">
    <?php if($pos->getImage()): ?>
        <img src="<?= $pos->getImageURL('small') ?>" class="card-img-top">
    <?php endif; ?>
    <div class="card-body">
        <div class="card-title"><?= htmlentities($pos->getName()) ?></div>
        <div class="text-muted">
            <?= $pos->getCreatedAt()->format('d F Y') ?> 
            <?php if(!empty($pos->getCategories())): ?>
            ::
            <?= implode(', ', $categories) ?>
            <?php endif; ?>
        </div>
        <p><?= $pos->getExcerpt() ?></p>
        <a href="<?= $r->url('post', ['slug' => $pos->getSlug(), 'id' => $pos->getID()]) ?>" class="btn btn-primary">Voir plus</a>
    </div>
</div>