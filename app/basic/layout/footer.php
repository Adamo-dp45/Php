    <footer>
        <hr>
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <?php require './functions/compteur.php';
                        ajouter_vue();
                        $vues = nombre_vues();
                    ?>
                    Il y'a <?= $vues ?> visite<?php if($vues > 1): ?>s<?php endif; ?> sur le site. 
                </div>
                <div class="col-md-4">
                    <form action="/newslater.php" method="post" class="form-inline">
                        <div class="form-group">
                            <input type="email" name="email" placeholder="Entrer votre email" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary mt-2">S'inscrire</button>
                    </form>
                </div>
                <div class="col-md-4">
                    <h5>Navigation</h5>
                    <ul class="list-unstyled text-small">
                        <li class="nav-item">
                            <a class="nav-link" href="index.php">Accueil</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="contact.php">Contact</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>