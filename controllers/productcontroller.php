<?php

class ProductController extends Controller {
    private $model;

    public function __construct() {
        $this->model =$this->model("productmodel");
    }

    public function index() {
        $records =$this->model->readAll();
        $this->view("products", ["products" => $records]);
    }

    public function save() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data =$_POST;
            $this->model->create($data);
        }
        header("Location: " . BASE_URL . "productcontroller");
        exit;
    }

    public function edit($id) {$aproduct = $this->model->readById($id);

        if (!$aproduct) {
            header("Location: " . BASE_URL . "productcontroller");
            exit;
        }

        $this->view("products", [
            "aproduct" => $aproduct,
            "products" => $this->model->readAll()
        ]);
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data =$_POST;
            $this->model->update($data);
        }
        header("Location: " . BASE_URL . "productcontroller");
        exit;
    }

    public function delete($id) {$aproduct = $this->model->readById($id);
        if ($aproduct) {
            $this->model->delete($id);
        }
        header("Location: " . BASE_URL . "productcontroller");
        exit;
    }
}

?>