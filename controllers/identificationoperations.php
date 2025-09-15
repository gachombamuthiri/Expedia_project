<?php
require_once 'db.php';
require_once 'DocumentModel.php';

$documentModel = new DocumentModel($pdo);

// Insert a new document
if (isset($_POST['add'])) {
    $documentType = $_POST['documenttype'];
    if ($documentModel->insertDocument($documentType)) {
        echo "Document added successfully!";
    } else {
        echo "Failed to add document.";
    }
}

// Fetch all documents
if (isset($_GET['list'])) {
    $documents = $documentModel->getAllDocuments();
    echo json_encode($documents);
}

// Get document by ID
if (isset($_GET['get'])) {
    $id = intval($_GET['get']);
    $document = $documentModel->getDocumentById($id);
    echo json_encode($document);
}

// Update a document
if (isset($_POST['update'])) {
    $id = intval($_POST['id']);
    $documentType = $_POST['documenttype'];
    if ($documentModel->updateDocument($id, $documentType)) {
        echo "Document updated successfully!";
    } else {
        echo "Failed to update document.";
    }
}

// Delete a document
if (isset($_POST['delete'])) {
    $id = intval($_POST['id']);
    if ($documentModel->deleteDocument($id)) {
        echo "Document deleted successfully!";
    } else {
        echo "Failed to delete document.";
    }
}
?>
