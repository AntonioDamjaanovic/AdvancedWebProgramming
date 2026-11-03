<?php
require_once 'iRadovi.php';

class DiplomskiRadovi implements iRadovi
{
    public $naziv_rada;
    public $tekst_rada;
    public $link_rada;
    public $oib_tvrtke;

    private static function db()
    {
        $db = new mysqli('localhost', 'root', '', 'radovi');
        $db->set_charset('utf8mb4');
        return $db;
    }

    public function create($data)
    {
        $this->naziv_rada = $data['naziv_rada'];
        $this->tekst_rada = $data['tekst_rada'];
        $this->link_rada  = $data['link_rada'];
        $this->oib_tvrtke = $data['oib_tvrtke'];
    }

    public function save()
    {
        $db = self::db();
        $stmt = $db->prepare(
            "INSERT INTO diplomski_radovi (naziv_rada, tekst_rada, link_rada, oib_tvrtke)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param('ssss', $this->naziv_rada, $this->tekst_rada, $this->link_rada, $this->oib_tvrtke);
        $stmt->execute();
        $db->close();
    }

    public function read()
    {
        $db = self::db();
        $rezultat = $db->query("SELECT * FROM diplomski_radovi ORDER BY id");
        $radovi = $rezultat->fetch_all(MYSQLI_ASSOC);
        $db->close();
        return $radovi;
    }

    public static function deleteAll()
    {
        $db = self::db();
        $db->query("TRUNCATE TABLE diplomski_radovi");
        $db->close();
    }
}