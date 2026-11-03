<?php
require_once 'DiplomskiRadovi.php';

$radovi = (new DiplomskiRadovi())->read();
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Diplomski radovi</title>
</head>
<body>
    <h1>Diplomski radovi (<?= count($radovi) ?>)</h1>
    <p><a href="fetch.php">Ponovno dohvati radove sa stranice</a></p>

    <?php foreach ($radovi as $r): ?>
        <h3><?= htmlspecialchars($r['naziv_rada']) ?></h3>
        OIB tvrtke: <?= $r['oib_tvrtke'] ?><br>
        Link: <a href="<?= htmlspecialchars($r['link_rada']) ?>"><?= htmlspecialchars($r['link_rada']) ?></a>
        <p><?= htmlspecialchars(mb_substr($r['tekst_rada'], 0, 300)) ?>...</p>
        <hr>
    <?php endforeach; ?>
</body>
</html>