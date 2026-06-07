<?php
require_once "config/koneksi.php";

$defaultFaq = [
    [
        'pertanyaan' => 'Apa fokus konten di situs ini?',
        'jawaban' => 'Kami menghadirkan berita dan pembahasan terbaru seputar teknologi AI.'
    ],
    [
        'pertanyaan' => 'Bagaimana cara menghubungi redaksi?',
        'jawaban' => 'Silakan gunakan halaman Kontak atau email ke support@example.com.'
    ],
    [
        'pertanyaan' => 'Apakah artikel bisa diunduh?',
        'jawaban' => 'Saat ini belum, namun Anda bisa membagikan tautannya ke rekan kerja atau media sosial.'
    ],
];

$faqItems = $defaultFaq;
$dbFaq = [];

$stmt = $koneksi->prepare("SELECT pertanyaan, jawaban FROM faq WHERE is_active = 1 ORDER BY created_at DESC");
if ($stmt) {
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $dbFaq[] = $row;
    }
}

if (!empty($dbFaq)) {
    $faqItems = array_merge($dbFaq, $defaultFaq);
}

include "navbar.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container py-5">
    <h1 class="mb-4">FAQ</h1>
    <div class="accordion" id="faqAccordion">
        <?php foreach ($faqItems as $index => $item): ?>
            <?php
                $itemId = 'faq' . ($index + 1);
                $bodyId = $itemId . 'body';
                $isFirst = $index === 0;
            ?>
            <div class="accordion-item">
                <h2 class="accordion-header" id="<?php echo $itemId; ?>">
                    <button class="accordion-button <?php echo $isFirst ? '' : 'collapsed'; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#<?php echo $bodyId; ?>" aria-expanded="<?php echo $isFirst ? 'true' : 'false'; ?>" aria-controls="<?php echo $bodyId; ?>">
                        <?php echo htmlspecialchars($item['pertanyaan']); ?>
                    </button>
                </h2>
                <div id="<?php echo $bodyId; ?>" class="accordion-collapse collapse <?php echo $isFirst ? 'show' : ''; ?>" aria-labelledby="<?php echo $itemId; ?>" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        <?php echo nl2br(htmlspecialchars($item['jawaban'])); ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include "footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
