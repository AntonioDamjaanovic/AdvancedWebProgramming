<?php
$key = "my_secret_key";
$method = "aes-256-cbc";
$dir = "uploads/";
$allowed = ["pdf", "jpeg", "jpg", "png"];

if (isset($_FILES["file"])) {
    $name = basename($_FILES["file"]["name"]);
    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));

    if (in_array($ext, $allowed)) {
        $data = file_get_contents($_FILES["file"]["tmp_name"]);
        $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length($method));
        $encrypted = openssl_encrypt($data, $method, $key, OPENSSL_RAW_DATA, $iv);
        file_put_contents($dir . $name . ".enc", $iv . $encrypted);
        echo "Uploaded and encrypted: $name<br>";
    } else {
        echo "Only pdf, jpeg, png allowed.<br>";
    }
}

if (isset($_GET["download"])) {
    $name = basename($_GET["download"]);
    $content = file_get_contents($dir . $name . ".enc");
    $ivLen = openssl_cipher_iv_length($method);
    $iv = substr($content, 0, $ivLen);
    $data = openssl_decrypt(substr($content, $ivLen), $method, $key, OPENSSL_RAW_DATA, $iv);

    header("Content-Disposition: attachment; filename=\"$name\"");
    echo $data;
    exit;
}
?>
<form method="post" enctype="multipart/form-data">
    <input type="file" name="file">
    <button type="submit">Upload</button>
</form>

<h3>Documents</h3>
<?php
foreach (glob($dir . "*.enc") as $f) {
    $name = basename($f, ".enc");
    echo "<a href='?download=" . urlencode($name) . "'>$name</a><br>";
}