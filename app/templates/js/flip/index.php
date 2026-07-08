<?php

$title = 'Animation flip | Php';
?>

<div class="container">
    <button id="btn" class="btn btn-primary mb-3">Recharger</button>
    <div class="cards">
        <?php for ($i = 3; $i <= 10; $i++): ?>
            <article class="card js-flip" id="card-<?= $i ?>">
                <img src="images/placeholder.png" class="card-image">
                <div class="card-body">
                <p>
                    Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ad adipisci aliquam aliquid doloremque dolores esse molestias quas, quos rem, reprehenderit sed tempore unde, voluptatem! Est exercitationem harum iste perspiciatis provident?
                </p>
                <p>
                    <a href="#" class="btn">
                    En savoir plus
                    </a>
                </p>
                </div>
            </article>
        <?php endfor ?>
    </div>
</div>
