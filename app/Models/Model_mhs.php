<?php
namespace Models;
use Libraries\Database;

class Model_mhs
{
    public function __construct()
    {
        $this->dbh = Database::getInstance();
    }

    function simpanData($nim,$nama)
    {
        $rs = $this->dbh->prepare("INSERT INTO mahasiswa (nim,nama) VALUES (?,?)");
        $rs->execute([$nim,$nama]);
    }

    function lihatData()
    {
        $rs = $this->dbh->query("SELECT * FROM mahasiswa");
        return $rs->fetchAll();
    }

    function lihatDataDetail($id)
    {
        $rs = $this->dbh->prepare("SELECT * FROM mahasiswa WHERE id=?");
        $rs->execute([$id]);
        return $rs->fetch();
    }

    function updateData($id,$nim,$nama)
    {
        $rs = $this->dbh->prepare("UPDATE mahasiswa SET nim=?, nama=? WHERE id=?");
        $rs->execute([$nim,$nama,$id]);
    }

    function deleteData($id)
    {
        $rs = $this->dbh->prepare("DELETE FROM mahasiswa WHERE id=?");
        $rs->execute([$id]);
    }
}
?>
