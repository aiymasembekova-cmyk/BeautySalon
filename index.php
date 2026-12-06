
<?php
require_once 'includes/db.php';

// Дерекқордан барлық қызметтерді алу
$stmt = $pdo->query("SELECT * FROM services ORDER BY id ASC");
$services = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Әр қызметтің фотосуреті
$serviceImages = [
    'Ботокс' => 'images/botox.jpg',
    'Перманент қас' => 'images/permanent_brows.jpg',
    'Маникюр' => 'images/manicure.jpg',
    'Макияж' => 'images/makeup.jpg',
    'Қас және кірпік' => 'images/brows_lashes.jpg',
    'Шаш үлгісі' => 'images/haircut.jpg'
];
?>

<!DOCTYPE html>
<html lang="kk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BeautySalon — Сұлулық салоны</title>
    <link rel="stylesheet" href="style.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #fff5f7;
            color: #44333a;
        }

        .hero {
            text-align: center;
            padding: 55px 20px;
        }

        .hero h2 {
            font-size: 32px;
            color: #bd4f79;
        }

        .hero p {
            max-width: 600px;
            margin: 15px auto 25px;
            line-height: 1.8;
        }

        .button {
            display: inline-block;
            background: #d96c91;
            color: white;
            padding: 14px 28px;
            text-decoration: none;
            border-radius: 9px;
            font-weight: bold;
            border: none;
            cursor: pointer;
        }

        .button:hover {
            background: #b94e78;
        }

        .services-section {
            padding: 25px 20px 55px;
            text-align: center;
        }

        .services-section h2 {
            color: #bd4f79;
            font-size: 30px;
        }

        .services {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            max-width: 1100px;
            margin: 30px auto;
        }

        .service {
            background: white;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 5px 18px #e8cbd5;
            transition: 0.3s;
            padding-bottom: 20px;
        }

        .service:hover {
            transform: translateY(-6px);
        }

        .service img {
            width: 100%;
            height: 210px;
            object-fit: cover;
            display: block;
        }

        .service h3 {
            color: #bd4f79;
            margin: 17px 12px 10px;
        }

        .service p {
            margin: 10px 15px;
            line-height: 1.5;
        }

        .price {
            font-weight: bold;
            color: #a9436b;
            font-size: 18px;
        }

        .booking {
            background: #f9dce6;
            padding: 45px 20px;
            text-align: center;
        }

        .booking h2 {
            color: #a9436b;
        }

        @media (max-width: 750px) {
            .services {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 500px) {
            .services {
                grid-template-columns: 1fr;
            }

            .hero h2 {
                font-size: 26px;
            }
        }
    </style>
</head>

<body>

<?php include 'includes/header.php'; ?>

<section class="hero">
    <h2>Өзіңізге күтім жасаңыз!</h2>

    <p>
        BeautySalon сұлулық салонына қош келдіңіз!
        Біз сізге шаш күтімі, маникюр, макияж және
        басқа да сұлулық қызметтерін ұсынамыз.
        Өзіңізге ұнайтын қызметті таңдап, қабылдауға жазылыңыз.
    </p>

    <a class="button" href="booking.php">
        Қабылдауға жазылу
    </a>
</section>

<section class="services-section" id="services">
    <h2>Біздің қызметтер</h2>
    <p>Сізге арналған сұлулық пен күтім қызметтері</p>

    <div class="services">

        <?php foreach ($services as $service): ?>

            <?php
            $name = $service['name'];
            $image = $serviceImages[$name] ?? 'images/haircut.jpg';
            ?>

            <div class="service">

                <img
                    src="<?= htmlspecialchars($image) ?>"
                    alt="<?= htmlspecialchars($name) ?>"
                >

                <h3>
                    <?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>
                </h3>

                <p>
                    <?= htmlspecialchars($service['description'], ENT_QUOTES, 'UTF-8') ?>
                </p>

                <p class="price">
                    <?= number_format((float)$service['price'], 0, '.', ' ') ?> ₸
                </p>

            </div>

        <?php endforeach; ?>

    </div>
</section>

<section class="booking">
    <h2>Өзіңізге уақыт бөліңіз!</h2>
    <p>Қалаған қызметіңізді таңдап, бізге жазылыңыз.</p>

    <a class="button" href="booking.php">
        Қазір жазылу
    </a>
</section>

<?php include 'includes/footer.php'; ?>

</body>
</html>
