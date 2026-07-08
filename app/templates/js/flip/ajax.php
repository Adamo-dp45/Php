<?php for ($i = 1; $i <= 7; $i++): ?>
    <article class="card js-flip <?php if($i === 6): ?>big<?php endif ?>" id="card-<?= $i ?>">
        <img src="images/placeholder.png" class="card-image">
        <div class="card-body">
            <p>
                AJAX Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ad adipisci aliquam aliquid doloremque dolores esse molestias quas, quos rem, reprehenderit sed tempore unde, voluptatem! Est exercitationem harum iste perspiciatis provident?
            </p>
            <p>
                <a href="#" class="btn">
                En savoir plus
                </a>
            </p>
        </div>
    </article>
<?php endfor ?>
