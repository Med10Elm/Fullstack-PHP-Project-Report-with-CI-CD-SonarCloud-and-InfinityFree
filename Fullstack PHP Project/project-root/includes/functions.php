<?php
require_once 'db.php';

function validateContact($data) {
    if (empty($data['first_name']) || empty($data['last_name']) ||
        empty($data['email']) || empty($data['phone'])) {
        return "Tous les champs sont obligatoires";
    }

    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        return "L'adresse e-mail est invalide"; 
    }

    if (!preg_match("/^[0-9+\- ]+$/", $data['phone'])) {
        return "Le numéro de téléphone est invalide";
    }

    return true;
}

function getContacts() {
    global $pdo;
    return $pdo->query("SELECT * FROM contacts ORDER BY id DESC")->fetchAll();
}

function getContact($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM contacts WHERE id=?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function addContact($data) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO contacts(first_name,last_name,email,phone)
        VALUES(?,?,?,?)");
    return $stmt->execute([
        $data['first_name'], $data['last_name'], $data['email'], $data['phone']
    ]);
}

function updateContact($id, $data) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE contacts SET first_name=?, last_name=?, email=?, phone=? WHERE id=?");
    return $stmt->execute([
        $data['first_name'], $data['last_name'], $data['email'], $data['phone'], $id
    ]);
}

function deleteContact($id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM contacts WHERE id=?");
    return $stmt->execute([$id]);
}
?>
