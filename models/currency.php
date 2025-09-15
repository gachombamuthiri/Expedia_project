<?php
class CurrencyModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Check if currency exists
    public function checkCurrency($currencyId, $currencyName) {
        $stmt = $this->conn->prepare("CALL CheckCurrency(?, ?)");
        $stmt->bind_param("is", $currencyId, $currencyName);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    // Insert new currency
    public function insertCurrency($currencyId, $currencyName, $defaultRate) {
        $stmt = $this->conn->prepare("CALL Insert_Currency(?, ?, ?)");
        $stmt->bind_param("isd", $currencyId, $currencyName, $defaultRate);
        return $stmt->execute();
    }

    // Fetch all currencies
    public function getCurrencies() {
        $result = $this->conn->query("CALL GetCurrencies()");
        $currencies = [];
        while ($row = $result->fetch_assoc()) {
            $currencies[] = $row;
        }
        return $currencies;
    }

    // Get details for a specific currency
    public function getCurrencyDetails($currencyId) {
        $stmt = $this->conn->prepare("CALL GetCurrencyDetails(?)");
        $stmt->bind_param("i", $currencyId);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    // Delete currency
    public function deleteCurrency($currencyId) {
        $stmt = $this->conn->prepare("CALL DeleteCurrency(?)");
        $stmt->bind_param("i", $currencyId);
        return $stmt->execute();
    }
}
?>
