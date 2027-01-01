<?php

class OrderDetailController extends Controller {
    private $detailModel;
    private $orderModel;
    private $productModel;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->detailModel  = $this->model("orderdetailmodel");
        $this->orderModel   = $this->model("ordermodel");
        $this->productModel = $this->model("productmodel");
    }

    public function index($orderNum = null) {
        if ($orderNum === null || $orderNum === '') {
            echo "Order ID is missing.";
            exit;
        }

        $order = $this->orderModel->readById($orderNum);
        if (!$order) {
            echo "Order not found in database.";
            exit;
        }

        $_SESSION['current_order_num'] = $orderNum;
        $this->view("orderdetails", [
            "order"    => $order,
            "details"  => $this->detailModel->readByOrder($orderNum),
            "products" => $this->productModel->readAll()
        ]);
    }

    public function save() {
        $data = $_POST;
        $this->detailModel->create($data);

        $orderNum = $data['order_num'] ?? $_SESSION['current_order_num'];
        $this->index($orderNum);
    }

    public function edit($id) {
        $detail = $this->detailModel->readById($id);
        if (!$detail) {
            exit;
        }

        $_SESSION['current_order_num'] = $detail['fld_order_num'];
        $this->view("orderdetails", [
            "order"    => $this->orderModel->readById($detail['fld_order_num']),
            "details"  => $this->detailModel->readByOrder($detail['fld_order_num']),
            "products" => $this->productModel->readAll(),
            "adetail"  => $detail
        ]);
    }

    public function update() {
        $data = $_POST;
        $this->detailModel->update($data);

        $this->index($_SESSION['current_order_num']);
    }

    public function delete($id) {
        $detail = $this->detailModel->readById($id);
        if (!$detail) {
            exit;
        }
        $this->detailModel->delete($id);

        $this->index($_SESSION['current_order_num']);
    }
}

?>