<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php'; // PDO connection

$id = $_GET['id'] ?? '';

if (!$id) {
    echo "Invalid Request — ID not found!";
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT * FROM tasks WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        // ধরে নিচ্ছি ডাটাবেজে আছে checkbox_status ফিল্ড (যেখানে '1','2','3' থাকে)
        $checked = $row['checkbox_status'] ?? ''; 
        ?>
        <!DOCTYPE html>
        <html lang="bn">
        <head>
            <meta charset="UTF-8">
            <title>ভিউ পেজ</title>
            <style>
                body {
                    font-family: Arial, sans-serif;
                    background: #f9f9f9;
                    padding: 20px;
                }
                .container {
                    background: white;
                    padding: 20px;
                    border-radius: 10px;
                    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
                    max-width: 700px;
                    margin: 40px auto;
                }
                h2 {
                    color: #333;
                }
                .notice {
                    color: red;
                    font-weight: bold;
                }
                .images img {
                    width: 100%;
                    max-width: 200px;
                    border-radius: 8px;
                    margin: 10px;
                    display: none; /* শুরুতে সব লুকানো থাকবে */
                }
                .progress {
                    width: 100%;
                    background: #e5e5e5;
                    border-radius: 20px;
                    overflow: hidden;
                    margin: 20px 0;
                }
                .progress-bar {
                    height: 20px;
                    background: #4caf50;
                    width: <?= htmlspecialchars($row['progress'] ?? 0) ?>%;
                    transition: width 0.5s ease;
                }
            </style>
        </head>
        <body>
        <div class="container">
            <h2><?= htmlspecialchars($row['title']) ?></h2>
            <p><strong>তারিখ:</strong> <?= htmlspecialchars($row['date'] ?? '') ?></p>
            <p class="notice"><?= htmlspecialchars($row['notice']) ?></p>

            <div class="images">
                <img id="img1" src="images/<?= htmlspecialchars($row['img1.jpg']) ?>" alt="Image 1">
                <img id="img2" src="images/<?= htmlspecialchars($row['image2']) ?>" alt="Image 2">
                <img id="img3" src="images/<?= htmlspecialchars($row['image3']) ?>" alt="Image 3">
            </div>

            <div class="progress">
                <div class="progress-bar"></div>
            </div>

            <details>
                <summary>বিস্তারিত দেখুন</summary>
                <p><?= nl2br(htmlspecialchars($row['details'])) ?></p>
            </details>

            <a href="index.php">⬅ ব্যাক</a>
        </div>

        <script>
            // ডাটাবেজ থেকে আসা চেকবক্স ভ্যালু
            const checkedValue = "<?= htmlspecialchars($checked) ?>";

            // সব ইমেজ লুকানো থাকবে
            document.querySelectorAll('.images img').forEach(img => img.style.display = 'none');

            // চেকবক্স অনুযায়ী ইমেজ দেখানো হবে
            if (checkedValue === '1') document.getElementById('img1').style.display = 'block';
            if (checkedValue === '2') document.getElementById('img2').style.display = 'block';
            if (checkedValue === '3') document.getElementById('img3').style.display = 'block';
        </script>
        </body>
        </html>
        <?php
    } else {
        echo "No record found!";
    }

} catch (PDOException $e) {
    echo "Database Error: " . htmlspecialchars($e->getMessage());
}
?>
