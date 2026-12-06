
<?php
require_once 'auth.php';
require_once 'includes/db.php';

$message = "";

// Қызметтер мен оларға бекітілген шеберлерді алу
$sql = "SELECT
            services.id,
            services.name,
            services.description,
            services.price,
            services.duration,
            services.master_id,
            masters.name AS master_name,
            masters.specialization
        FROM services
        LEFT JOIN masters ON services.master_id = masters.id
        ORDER BY services.id ASC";

$services = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

// Жазылымды сақтау
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["clientName"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $serviceId = (int)($_POST["service"] ?? 0);
    $masterId = (int)($_POST["master_id"] ?? 0);
    $date = trim($_POST["date"] ?? "");
    $time = trim($_POST["time"] ?? "");
    $comment = trim($_POST["comment"] ?? "");

    if (
        $name === "" ||
        $phone === "" ||
        $serviceId <= 0 ||
        $masterId <= 0 ||
        $date === "" ||
        $time === ""
    ) {
        $message = "Барлық міндетті өрістерді толтырыңыз!";
    } else {

        // Таңдалған қызмет пен шебердің сәйкестігін тексеру
        $check = $pdo->prepare(
            "SELECT name, master_id FROM services WHERE id = ?"
        );
        $check->execute([$serviceId]);
        $selectedService = $check->fetch(PDO::FETCH_ASSOC);

        if (
            !$selectedService ||
            (int)$selectedService["master_id"] !== $masterId
        ) {
            $message = "Қызмет пен шеберді дұрыс таңдаңыз!";
        } else {

            // Жазылымды дерекқорға сақтау
            $insert = $pdo->prepare(
                "INSERT INTO bookings
                (client_name, phone, service, booking_date,
                 booking_time, comment, master_id)
                VALUES (?, ?, ?, ?, ?, ?, ?)"
            );

            $insert->execute([
                $name,
                $phone,
                $selectedService["name"],
                $date,
                $time,
                $comment,
                $masterId
            ]);

            $message = "Құрметті " .
                htmlspecialchars($name, ENT_QUOTES, 'UTF-8') .
                "! Жазылымыңыз сәтті қабылданды.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="kk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Қызметке жазылу | BeautySalon</title>

    <!-- Негізгі сайттың CSS дизайны -->
    <link rel="stylesheet" href="style.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #fff0f5;
            color: #4a2535;
        }

        .container {
            max-width: 500px;
            margin: 35px auto;
            padding: 30px;
            background: white;
            border-radius: 18px;
            box-shadow: 0 5px 20px #e9b6c8;
        }

        h2 {
            text-align: center;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            margin-top: 7px;
            border: 1px solid #e5b5c5;
            border-radius: 8px;
            font-size: 15px;
        }

        textarea {
            resize: vertical;
            min-height: 80px;
        }

        button {
            width: 100%;
            padding: 14px;
            margin-top: 22px;
            background: #d95f8a;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background: #bd4772;
        }

        .back {
            text-align: center;
            margin-top: 20px;
        }

        a {
            color: #bd4772;
            text-decoration: none;
        }

        .message {
            text-align: center;
            color: #bd4772;
            font-weight: bold;
        }

        @media (max-width: 600px) {
            .container {
                margin: 20px;
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<?php include 'includes/header.php'; ?>

<div class="container">

    <h2>Қызметке жазылу</h2>

    <?php if ($message !== ""): ?>
        <p class="message">
            <?= $message ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="booking.php">

        <label for="clientName">Аты-жөніңіз</label>
        <input
            type="text"
            id="clientName"
            name="clientName"
            placeholder="Атыңызды енгізіңіз"
            required
        >

        <label for="phone">Телефон нөмірі</label>
        <input
            type="tel"
            id="phone"
            name="phone"
            placeholder="+7 700 000 00 00"
            required
        >

        <label for="service">Қызмет түрі</label>
        <select id="service" name="service" required>
            <option value="">Қызметті таңдаңыз</option>

            <?php foreach ($services as $item): ?>
                <option
                    value="<?= (int)$item['id'] ?>"
                    data-master="<?= (int)$item['master_id'] ?>"
                    data-master-name="<?= htmlspecialchars($item['master_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                >
                    <?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?>
                    — <?= number_format((float)$item['price'], 0, '.', ' ') ?> ₸
                </option>
            <?php endforeach; ?>
        </select>

        <label for="master">Шебер</label>
        <select id="master" name="master_id" required disabled>
            <option value="">Алдымен қызметті таңдаңыз</option>
        </select>

        <label for="date">Күні</label>
        <input type="date" id="date" name="date" required>

        <label for="time">Уақыты</label>
        <input type="time" id="time" name="time" required>

        <label for="comment">Қосымша ескерту</label>
        <textarea
            id="comment"
            name="comment"
            placeholder="Қалауыңыз болса, жазыңыз"
        ></textarea>

        <button type="submit">Жазылуды растау</button>

    </form>

    <p class="back">
        <a href="index.php">← Басты бетке оралу</a>
    </p>

</div>

<script>
    // Қызмет таңдалғанда оған бекітілген шеберді көрсету
    const serviceSelect = document.getElementById("service");
    const masterSelect = document.getElementById("master");

    serviceSelect.addEventListener("change", function () {
        const option = this.options[this.selectedIndex];

        masterSelect.innerHTML = "";

        const masterId = option.dataset.master;
        const masterName = option.dataset.masterName;

        if (masterId && masterName) {
            const newOption = document.createElement("option");

            newOption.value = masterId;
            newOption.textContent = masterName;
            newOption.selected = true;

            masterSelect.appendChild(newOption);
            masterSelect.disabled = false;
        } else {
            masterSelect.innerHTML =
                '<option value="">Бұл қызметке шебер бекітілмеген</option>';
            masterSelect.disabled = true;
        }
    });

    // Өткен күндерді таңдауға жол бермеу
    document.getElementById("date").min =
        new Date().toLocaleDateString("en-CA");
</script>

<?php include 'includes/footer.php'; ?>

</body>
</html>
