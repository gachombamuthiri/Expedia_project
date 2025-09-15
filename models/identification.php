<?php
class DocumentModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Insert a new document
    public function insertDocument($documentType) {
        $stmt = $this->pdo->prepare("CALL Insert_Document(:documenttype)");
        $stmt->bindParam(':documenttype', $documentType, PDO::PARAM_STR);
        return $stmt->execute();
    }

    // Fetch all documents
    public function getAllDocuments() {
        $stmt = $this->pdo->query("CALL GetAllDocuments()");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Fetch document by ID
    public function getDocumentById($id) {
        $stmt = $this->pdo->prepare("CALL GetDocumentById(:id)");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Update document by ID
    public function updateDocument($id, $documentType) {
        $stmt = $this->pdo->prepare("CALL Update_Document(:id, :documenttype)");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':documenttype', $documentType, PDO::PARAM_STR);
        return $stmt->execute();
    }

    // Delete document by ID
    public function deleteDocument($id) {
        $stmt = $this->pdo->prepare("CALL Delete_Document(:id)");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
?>
