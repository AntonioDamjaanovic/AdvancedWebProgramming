<?php
require_once 'DiplomskiRadovi.php';
require_once 'helpers.php';

set_time_limit(0);

DiplomskiRadovi::deleteAll();
$broj = 0;

for ($i = 2; $i <= 6; $i++) {
    $xp = xpath(fetch("https://stup.ferit.hr/index.php/zavrsni-radovi/page/$i/"));

    foreach ($xp->query("//img") as $img) {
        if (!preg_match('~/(\d{11})\.png~', $img->getAttribute('src'), $oib)) {
            continue;
        }

        $node = $img->parentNode;
        while ($node && $xp->query(".//h2/a", $node)->length == 0) {
            $node = $node->parentNode;
        }
        if (!$node) continue;

        $a = $xp->query(".//h2/a", $node)->item(0);
        $link = $a->getAttribute('href');

        $xp2 = xpath(fetch($link));
        $sadrzaj = $xp2->query("//div[contains(@class,'entry-content')]");
        $tekst = $sadrzaj->length ? $sadrzaj->item(0)->textContent : '';

        $rad = new DiplomskiRadovi();
        $rad->create([
            'naziv_rada' => trim($a->textContent),
            'tekst_rada' => trim($tekst),
            'link_rada'  => $link,
            'oib_tvrtke' => $oib[1],
        ]);
        $rad->save();
        $broj++;
    }
}

echo "Spremljeno radova: $broj<br>";
echo "<a href='index.php'>Prikaži radove</a>";