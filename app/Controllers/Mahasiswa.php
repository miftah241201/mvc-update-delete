<?php
namespace Controllers;
use Models\Model_mhs;

class Mahasiswa
{
    public function __construct()
    {
        $this->mhs = new Model_mhs();
    }

    public function index()
    {
        $rs = $this->mhs->lihatData(); // ambil semua data
        require_once 'app/Views/index.php';
    }

    public function show_data()
    {
        if (isset($_GET['id'])) {
            $rs = $this->mhs->lihatDataDetail($_GET['id']);
            require_once 'app/Views/mhsDetail.php';
        } else {
            $rs = $this->mhs->lihatData();
            require_once 'app/Views/mhsList.php';
        }
    }

    public function save()
    {
        if (isset($_POST['nim']) && isset($_POST['nama'])) {
            $this->mhs->simpanData($_POST['nim'], $_POST['nama']);
        }
        $this->index();
    }

    public function edit()
    {
        if (isset($_GET['id'])) {
            $data = $this->mhs->lihatDataDetail($_GET['id']);
            require_once 'app/Views/mhsEdit.php';
        } else {
            $this->index();
        }
    }

    public function update()
    {
        if (isset($_POST['id']) && isset($_POST['nim']) && isset($_POST['nama'])) {
            $this->mhs->updateData($_POST['id'], $_POST['nim'], $_POST['nama']);
        }
        $this->index();
    }

    public function delete()
    {
        if (isset($_GET['id'])) {
            $this->mhs->deleteData($_GET['id']);
        }
        $this->index();
    }
}
?>
