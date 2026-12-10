<?php
class DrinkController
{
    private $drink;
    public function __construct()
    {
        $this->drink = new Drink();
    }
    public function index()
    {
        $drinks = $this->drink->getAll();
        $title = 'danh sach do uong';
        $content_view = 'drinks/index.php';
        require PATH_VIEW_MAIN;
    }
    public function create()
    {
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $price = trim($_POST['price'] ?? '');
            $type_id = $_POST['type_id'] ?? '';

            if ($name === '' || !is_numeric($price) || !ctype_digit((string) $type_id)) {
                $error = 'Vui lòng nhập tên, giá hợp lệ và chọn loại đồ uống.';
            } else {
                $this->drink->create($name, $price, (int) $type_id);
                header('Location: ' . BASE_URL . '?action=drinks');
                exit;
            }
        }

        $types = $this->drink->getTypes();
        $title = 'them do uong';
        $content_view = 'drinks/create.php';
        require PATH_VIEW_MAIN;
    }
    public function edit()
    {
        $id = (int) ($_GET['id'] ?? 0);
        $drink = $this->drink->find($id);

        if (!$drink) {
            http_response_code(404);
            exit('Không tìm thấy đồ uống.');
        }

        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $price = trim($_POST['price'] ?? '');
            $type_id = $_POST['type_id'] ?? '';

            if ($name === '' || !is_numeric($price) || !ctype_digit((string) $type_id)) {
                $error = 'Vui lòng nhập tên, giá hợp lệ và chọn loại đồ uống.';
            } else {
                $this->drink->update($id, $name, $price, (int) $type_id);
                header('Location: ' . BASE_URL . '?action=drinks');
                exit;
            }
        }

        $types = $this->drink->getTypes();
        $title = 'Sửa đồ uống';
        $content_view = 'drinks/edit.php';
        require PATH_VIEW_MAIN;
    }
    public function delete()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->drink->delete((int) ($_POST['id'] ?? 0));
        }
        header('Location: ' . BASE_URL . '?action=drinks');
        exit;
    }



}