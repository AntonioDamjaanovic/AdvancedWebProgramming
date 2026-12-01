<?php
$conn = new mysqli("localhost", "root", "", "lv2");
$conn->set_charset("utf8");

$backup = "";
$tables = $conn->query("SHOW TABLES");

while ($t = $tables->fetch_row()) {
    $table = $t[0];
    $rows = $conn->query("SELECT * FROM `$table`");

    while ($row = $rows->fetch_assoc()) {
        $columns = implode(", ", array_keys($row));
        $values = implode("', '", array_map([$conn, 'real_escape_string'], $row));
        $backup .= "INSERT INTO $table ($columns)\nVALUES ('$values');\n";
    }
}

$file = "backup_" . date("Y-m-d_H-i-s") . ".txt";
file_put_contents($file, $backup);

file_put_contents($file . ".gz", gzencode($backup));

echo "Backup saved to $file and compressed to $file.gz";