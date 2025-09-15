<?php
require_once 'CurrencyModel.php';

class CurrencyController {
    private $model;

    public function __construct($db) {
        $this->model = new CurrencyModel($db);
    }

    public function checkCurrency($id, $name) {
        return $this->model->checkCurrency($id, $name);
    }

    public function addCurrency($id, $name, $rate) {
        if ($this->model->insertCurrency($id, $name, $rate)) {
            return "Currency added successfully.";
        }
        return "Failed to add currency.";
    }

    public function listCurrencies() {
        return $this->model->getCurrencies();
    }

    public function viewCurrency($id) {
        return $this->model->getCurrencyDetails($id);
    }

    public function removeCurrency($id) {
        if ($this->model->deleteCurrency($id)) {
            return "Currency deleted successfully.";
        }
        return "Failed to delete currency.";
    }
}
?>
