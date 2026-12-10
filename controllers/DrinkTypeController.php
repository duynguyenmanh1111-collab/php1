<?php
class DrinkTypeController
{
    private $drinkType;

    public function __construct()
    {
        $this->drinkType = new DrinkType();
    }

    public function index()
    {
        $types = $this->drinkType->getAll();
        $title = 'Danh sach loai do uong';
        $content_view = 'drinktypes/index.php';
        require PATH_VIEW_MAIN;
    }

    public function create()
    {
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');

            if ($name === '') {
                $error = 'Vui long nhap ten loai do uong.';
            } else {
                $this->drinkType->create($name);
                header('Location: ' . BASE_URL . '?action=drinktypes');
                exit;
            }
        }

        $title = 'Them loai do uong';
        $content_view = 'drinktypes/create.php';
        require PATH_VIEW_MAIN;
    }

    public function edit()
    {
        $id = (int) ($_GET['id'] ?? 0);
        $type = $this->drinkType->find($id);

        if (!$type) {
            http_response_code(404);
            exit('Khong tim thay loai do uong.');
        }

        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');

            if ($name === '') {
                $error = 'Vui long nhap ten loai do uong.';
            } else {
                $this->drinkType->update($id, $name);
                header('Location: ' . BASE_URL . '?action=drinktypes');
                exit;
            }
        }

        $title = 'Sua loai do uong';
        $content_view = 'drinktypes/edit.php';
        require PATH_VIEW_MAIN;
    }

    public function delete()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int) ($_POST['id'] ?? 0);
            if ($id > 0 && !$this->drinkType->isInUse($id)) {
                $this->drinkType->delete($id);
            }
        }
        header('Location: ' . BASE_URL . '?action=drinktypes');
        exit;
    }
}
