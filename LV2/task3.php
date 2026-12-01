<?php
$xml = simplexml_load_file("LV2.xml");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Profiles</title>
    <style>
        .profile { border: 1px solid #ccc; padding: 10px; margin: 10px; width: 350px; display: inline-block; vertical-align: top; }
    </style>
</head>
<body>
<?php foreach ($xml->record as $p): ?>
    <div class="profile">
        <img src="<?= $p->slika ?>" alt="photo"><br>
        <b><?= $p->ime ?> <?= $p->prezime ?></b><br>
        <?= $p->email ?><br>
        <p><?= $p->zivotopis ?></p>
    </div>
<?php endforeach; ?>
</body>
</html>
