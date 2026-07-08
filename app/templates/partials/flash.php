<?php if(isset($_SESSION['flash'])): ?>
    <div class="container mt-3">
        <?php foreach($_SESSION['flash'] as $type => $message): ?>
            <div class="alert alert-<?= $type ?> alert-dismissible text-<?= $type ?> text-center lead fade show" role="alert">
                <strong><?= $message ?></strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endforeach; ?>
        <?php unset($_SESSION['flash']) ?>
    </div>
<?php endif; ?>