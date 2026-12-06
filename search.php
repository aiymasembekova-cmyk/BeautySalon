
<?php
require_once 'includes/db.php';

// Іздеу сөзін алу
$search = trim($_GET['search'] ?? '');

// Қызметтерге арналған фотосуреттер
$serviceImages = [
    'Ботокс' => 'images/botox.jpg',
    'Перманент қас' => 'images/permanent_brows.jpg',
    'Маникюр' => 'images/manicure.jpg',
    'Макияж' => 'images/makeup.jpg',
    'Қас және кірпік' => 'images/brows_lashes.jpg',
    'Шаш үлгісі' => 'images/haircut.jpg'
];

// Дерекқордан қызметтерді іздеу
if ($search !== '') {
    $stmt = $pdo->prepare(
        "SELECT * FROM services WHERE name LIKE :search ORDER BY id ASC"
    );
    $stmt->execute(['search' => "%$search%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM services ORDER BY id ASC");
}

$services = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="kk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Қызмет іздеу | BeautySalon</title>
    <link rel="stylesheet" href="style.css">

    <style>
        .search-container {
            max-width: 1150px;
            margin: 40px auto;
            padding: 20px;
            text-align: center;
        }

        .search-container h2 {
            color: #b94e78;
            font-size: 30px;
        }

        .search-form {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin: 25px auto 35px;
            max-width: 600px;
        }

        .search-form input {
            flex: 1;
            padding: 13px;
            border: 1px solid #e5a6bd;
            border-radius: 8px;
            font-size: 16px;
        }

        .search-form button {
            background: #c75c85;
            color: white;
            border: none;
            padding: 13px 25px;
            border-radius: 8px;
            cursor: pointer;
        }

        .search-form button:hover {
            background: #a83d68;
        }

        .service-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            margin-top: 25px;
        }

        .service-card {
            background: white;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 14px rgba(0,0,0,0.10);
            padding-bottom: 20px;
            transition: transform 0.2s;
        }

        .service-card:hover {
            transform: translateY(-5px);
        }

        .service-card img {
            width: 100%;
            height: 210px;
            object-fit: cover;
            display: block;
        }

        .service-card h3 {
            color: #a83d68;
            margin: 17px 10px 8px;
        }

        .service-card p {
            color: #555;
            margin: 8px 12px;
        }

        .service-price {
            color: #b94e78;
            font-weight: bold;
            font-size: 18px;
        }

        .no-results {
            color: #a83d68;
            margin: 30px;
            font-size: 18px;
        }

        @media (max-width: 750px) {
            .service-cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 500px) {
            .service-cards {
                grid-template-columns: 1fr;
            }

            .search-form {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<?php include 'includes/header.php'; ?>

<main class="search-container">

    <h2>Қызмет іздеу</h2>
    <p>Өзіңізге қажетті сұлулық қызметін табыңыз</p>

    <form method="GET" action="search.php" class="search-form">
        <input
            type="text"
            name="search"
            placeholder="Қызмет атауын енгізіңіз..."
            value="<?= htmlspecialchars($search) ?>"
        >
        <button type="submit">Іздеу</button>
    </form>

    <div class="service-cards">

        <?php if (!empty($services)): ?>

            <?php foreach ($services as $service): ?>

                <?php
                $name = $service['name'];
                $image = $serviceImages[$name] ?? 'images/haircut.jpg';
                ?>

                <div class="service-card">

                    <img
                        src="<?= htmlspecialchars($image) ?>"
                        alt="<?= htmlspecialchars($name) ?>"
                    >

                    <h3><?= htmlspecialchars($name) ?></h3>

                    <?php if (!empty($service['description'])): ?>
                        <p><?= htmlspecialchars($service['description']) ?></p>
                    <?php endif; ?>

                    <p class="service-price">
                        Бағасы: <?= number_format((float)$service['price'], 0, '.', ' ') ?> ₸
                    </p>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <p class="no-results">Мұндай қызмет табылмады.</p>

        <?php endif; ?>

    </div>

</main>

<?php include 'includes/footer.php'; ?>

</body>
</html>
