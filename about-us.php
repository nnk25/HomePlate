<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - HomePlate</title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <style>
        * {
            padding: 0;
            margin: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #f7f5f0;
            color: #1f1f1f;
        }

        .about-page {
            min-height: 70vh;
            max-width: 900px;
            margin: 0 auto;
            padding: 48px 24px 64px;
        }

        .about-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.08);
        }

        .about-card h1 {
            font-size: 2.5rem;
            margin-bottom: 16px;
        }

        .about-card p {
            font-size: 1rem;
            line-height: 1.7;
            margin-bottom: 16px;
        }

        .about-highlights {
            margin: 24px 0;
            padding-left: 20px;
        }

        .about-highlights li {
            margin-bottom: 12px;
            line-height: 1.6;
        }

        .about-actions {
            display: flex;
            gap: 12px;
            margin-top: 24px;
            flex-wrap: wrap;
        }

        .about-link {
            display: inline-block;
            padding: 12px 18px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
        }

        .about-link.primary {
            background: #1f1f1f;
            color: #ffffff;
        }

        .about-link.secondary {
            background: #ece7dc;
            color: #1f1f1f;
        }

        @media (max-width: 640px) {
            .about-page {
                padding: 32px 16px 48px;
            }

            .about-card {
                padding: 24px;
            }

            .about-card h1 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <?php require_once 'includes/components/searchnav.php'; ?>

    <main class="about-page">
        <section class="about-card">
            <h1>About HomePlate</h1>
            <p>
                HomePlate is a simple platform that connects people with homemade meals prepared by local cooks.
                Our goal is to make food feel more personal, more accessible, and closer to home.
            </p>
            <p>
                We built HomePlate to support neighborhood chefs, give customers more meaningful meal choices,
                and create flexible delivery opportunities in one place.
            </p>

            <ul class="about-highlights">
                <li>Discover fresh homemade meals from local cooks.</li>
                <li>Support small food businesses in your community.</li>
                <li>Enjoy a straightforward ordering and delivery experience.</li>
            </ul>

            <div class="about-actions">
                <a class="about-link primary" href="<?= base_path('meals/explore/index.php') ?>">Browse meals</a>
                <a class="about-link secondary" href="<?= base_path('register') ?>">Join HomePlate</a>
            </div>
        </section>
    </main>

    <?php require_once 'includes/components/footer.php'; ?>
    
</body>
</html>