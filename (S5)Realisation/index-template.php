
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WorldGuide | Discover the World</title>
    <link rel="stylesheet" href="realisation.css">
</head>

<body>

    <header>
        <h1>WORLD<span>GUIDE</span></h1>

        <nav>
            <?php foreach ($links as $link): ?>
                <a href="<?= $link['lien'] ?>">
                    <?= $link['nom'] ?>
                </a>
            <?php endforeach; ?>
        </nav>
    </header>

    <section id="hero">
        <h1>Discover the World</h1>

        <p>
            Explore amazing destinations, discover different cultures
            and create unforgettable memories with WorldGuide.
        </p>

        <a href="#destination" class="hero-button">
            Explore Destinations
        </a>
    </section>

    <main>

        <section id="destination">
            <h1>Explore Our Destinations</h1>

            <p class="section-description">
                Discover beautiful places around the world.
            </p>

            <div class="destination">

                <?php foreach ($destinations as $destination): ?>

                    <article class="card">

                        <img src="<?= $destination['image'] ?>" alt="">

                        <h2><?= $destination['nom'] ?></h2>

                        <p><?= $destination['description'] ?></p>

                        <a href="programme.php" class="card-button">
                            Voir le programme
                        </a>

                    </article>

                <?php endforeach; ?>

            </div>
        </section>

        <section id="why">

            <h1>Why Choose WorldGuide?</h1>

            <p class="section-description">
                Your journey starts with discovery.
            </p>

            <div class="features">

                <?php foreach ($features as $feature): ?>

                    <div class="feature-card">

                        <h3><?= $feature['nom'] ?></h3>

                        <p><?= $feature['description'] ?></p>

                    </div>

                <?php endforeach; ?>

            </div>

        </section>

        <section id="reviews">

            <h1>Reviews & Stories</h1>

            <p class="section-description">
                Discover what travelers say about WorldGuide.
            </p>

            <?php foreach ($reviews as $review): ?>

                <div class="review-card">

                    <h3><?= $review['nom'] ?></h3>

                    <p><?= $review['pays'] ?></p>

                    <p><?= $review['commentaire'] ?></p>

                </div>

            <?php endforeach; ?>

        </section>

    </main>

    <footer>
        <h3>WORLDGUIDE</h3>
        <p>Discover the world, one destination at a time.</p>
        <p>&copy; WorldGuide 2026</p>
    </footer>

</body>
</html>
