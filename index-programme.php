
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WorldGuide | Tourist Programme</title>
    <link rel="stylesheet" href="realisation.css">
</head>

<body>

    <header>
        <h1>WORLD<span>GUIDE</span></h1>

        <nav>
            <a href="index.php">Home</a>
            <a href="index.php#destination">Destinations</a>
        </nav>
    </header>

    <section id="hero">
        <h1>Tourist Programme</h1>

        <p>
            Discover a simple travel programme and enjoy
            unforgettable experiences around the world.
        </p>

        <a href="index.php#destination" class="hero-button">
            Explore Destinations
        </a>
    </section>

    <main>

        <section id="destination">

            <h1>Discover Our Travel Programme</h1>

            <p>Choose your destination and discover the world.</p>

            <div class="destination">

                <?php foreach ($destinations as $destination): ?>

                    <article class="card">

                        <img src="<?= $destination['image'] ?>" alt="">

                        <h2><?= $destination['nom'] ?></h2>

                        <p><?= $destination['description'] ?></p>

                    </article>

                <?php endforeach; ?>

            </div>

        </section>

        <section id="why">

            <h1>Our Tourist Programme</h1>

            <div class="features">

                <div class="feature-card">
                    <h3>Day 1 - Discovery</h3>
                    <p>Discover the city and visit its famous places.</p>
                </div>

                <div class="feature-card">
                    <h3>Day 2 - Culture</h3>
                    <p>Explore local culture, traditions and museums.</p>
                </div>

                <div class="feature-card">
                    <h3>Day 3 - Experience</h3>
                    <p>Enjoy local activities and discover new experiences.</p>
                </div>

            </div>

        </section>

    </main>

    <footer>
        <h3>WORLDGUIDE</h3>
        <p>&copy; WorldGuide 2026</p>
    </footer>

</body>
</html>
