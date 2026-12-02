<?php
$nomSite = "CIEL CTF";

$defis = [
    [
        "titre" => "Le mot de passe oublié",
        "categorie" => "Linux",
        "difficulte" => "Facile",
        "points" => 100,
        "description" => "Retrouvez le mot de passe d'un utilisateur.",
        "icone" => "bi-terminal"
    ],
    [
        "titre" => "Message mystérieux",
        "categorie" => "Cryptographie",
        "difficulte" => "Facile",
        "points" => 150,
        "description" => "Décryptez ce message étrange.",
        "icone" => "bi-lock-fill"
    ],
    [
        "titre" => "Sur les traces du réseau",
        "categorie" => "Réseau",
        "difficulte" => "Moyen",
        "points" => 250,
        "description" => "Trouvez l'adresse réseau cachée.",
        "icone" => "bi-diagram-3"
    ]
];
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($nomSite) ?> - Accueil</title>

    <!-- Icônes vectorielles (Bootstrap Icons) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<header class="barre-haute">

    <a href="index.php" class="identite">
        <img src="assets/images/logo.png" alt="Logo CIEL CTF">
        <span>CIEL <b>CTF</b></span>
    </a>

    <nav class="navigation">
        <a href="index.php" class="actif"><i class="bi bi-house-door-fill"></i> Accueil</a>
        <a href="classement.php"><i class="bi bi-trophy-fill"></i> Classement</a>
        <a href="defis.php"><i class="bi bi-grid-fill"></i> Défis</a>
        <a href="apropos.php"><i class="bi bi-info-circle-fill"></i> À propos</a>
    </nav>

    <a href="connexion.php" class="bouton-connexion">
        <i class="bi bi-person-fill"></i> Connexion
    </a>

</header>


<main>

    <!-- Grande présentation du site -->
    <section class="banniere" id="accueil">

        <div class="banniere-texte">

            <h1>CIEL <span>CTF</span></h1>

            <p>
                Relevez des défis, développez vos compétences
                en cybersécurité.
            </p>

            <a href="defis.php" class="bouton-principal">
                <i class="bi bi-play-fill"></i> Commencer les défis
            </a>

        </div>

        <div class="visuel-logo">

            <img src="assets/images/logo.png" alt="Chapeau noir et œil rouge">

        </div>

    </section>


    <!-- Statistiques -->
    <section class="statistiques">

        <div class="stat">
            <span class="stat-icone"><i class="bi bi-trophy-fill"></i></span>

            <div>
                <strong>30</strong>
                <small>Défis disponibles</small>
            </div>
        </div>


        <div class="separateur"></div>


        <div class="stat">
            <span class="stat-icone"><i class="bi bi-folder-fill"></i></span>

            <div>
                <strong>6</strong>
                <small>Catégories</small>
            </div>
        </div>


        <div class="separateur"></div>


        <div class="stat">
            <span class="stat-icone"><i class="bi bi-people-fill"></i></span>

            <div>
                <strong>0</strong>
                <small>Joueurs inscrits</small>
            </div>
        </div>

    </section>


    <!-- Défis populaires -->
    <section class="section-defis" id="defis">

        <div class="titre-section">

            <h2>
                <span>//</span> Défis populaires
            </h2>

            <a href="defis.php">
                Voir tous les défis <i class="bi bi-arrow-right"></i>
            </a>

        </div>


        <div class="cartes-defis">

            <?php foreach ($defis as $defi): ?>

                <article class="carte-defi">

                    <div class="carte-haut">

                        <div class="icone-defi">
                            <i class="bi <?= htmlspecialchars($defi["icone"]) ?>"></i>
                        </div>

                        <div class="contenu-defi">

                            <h3>
                                <?= htmlspecialchars($defi["titre"]) ?>
                            </h3>

                            <span class="categorie">
                                <?= htmlspecialchars($defi["categorie"]) ?>
                            </span>

                            <span class="niveau <?= $defi["difficulte"] === "Facile" ? "facile" : "moyen" ?>">
                                ● <?= htmlspecialchars($defi["difficulte"]) ?>
                            </span>

                        </div>

                    </div>

                    <p class="description">
                        <?= htmlspecialchars($defi["description"]) ?>
                    </p>

                    <span class="points">
                        <?= (int)$defi["points"] ?> XP
                    </span>

                </article>

            <?php endforeach; ?>

        </div>

    </section>

</main>


<!-- Pied de page -->
<footer>

    <div class="pied-gauche">

        <img src="assets/images/logo.png" alt="">

        <span>
            <b>CIEL CTF</b> — Plateforme de défis en cybersécurité
        </span>

    </div>

    <span class="pied-droite">
        Projet Loucas &amp; Ethan - Bac Pro CIEL
    </span>

</footer>


</body>
</html>