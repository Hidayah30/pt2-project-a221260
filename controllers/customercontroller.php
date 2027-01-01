<?php

class CustomerController extends Controller {
    private $model;

    public function __construct() {
        $this->model = $this->model("customermodel");
    }

    public function index() {
        $records = $this->model->readAll();
        $this->view("customers", ["customers" => $records]);
    }

    public function save() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $_POST;
            $this->model->create($data);
        }
        header("Location: " . BASE_URL . "customercontroller");
        exit;
    }

    public function edit($id) {
        $acustomer = $this->model->readById($id);

        if (!$acustomer) {
            header("Location: " . BASE_URL . "customercontroller");
            exit;
        }

        $this->view("customers", [
            "acustomer" => $acustomer,
            "customers" => $this->model->readAll()
        ]);
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $_POST;
            $this->model->update($data);
        }
        header("Location: " . BASE_URL . "customercontroller");
        exit;
    }

    public function delete($id) {
        $acustomer = $this->model->readById($id);
        if ($acustomer) {
            $this->model->delete($id);
        }
        header("Location: " . BASE_URL . "customercontroller");
        exit;
    }
}

?>