<?php 
require_once "../includes/functions.php"; 
$contacts = getContacts(); 
?> 

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Contacts</title>
    <link rel="icon" type="image/x-icon" href="public/favicon.ico">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.lordicon.com/lordicon.js"></script>
    <link rel="stylesheet" href="style_index.css">
    <link rel="icon" type="image/x-icon" href="icon.png">

    
</head>
<body>
<div class="container">
    <div class="header">
        <h2><lord-icon
            src="https://cdn.lordicon.com/iuqrftwp.json"
            trigger="loop"
            delay="2000"
            colors="primary:#3080e8"
            style="width:60px;height:60px">
        </lord-icon> LISTE DES CONTACTS</h2>
        <div class="add-contact">
                <lord-icon
                    src="https://cdn.lordicon.com/fspidoxv.json"
                    trigger="loop"
                    delay="2000"
                    colors="primary:#3080e8"
                    style="width:40px;height:40px">
                </lord-icon>
                    <a href="create.php" class="button-text">AJOUTER UN CONTACT </a>
        </div>

    </div>
<table>
    <tr>
        <th>
            <span class="icon-text">
                <lord-icon
                    src="https://cdn.lordicon.com/spzqjmbt.json" 
                    trigger="loop"
                    delay="2000"  
                    style="width:22px;height:22px;">
                </lord-icon> 
                Prénom
            </span>
        </th>
        <th>
            <span class="icon-text">
                <lord-icon 
                    src="https://cdn.lordicon.com/spzqjmbt.json"
                    trigger="loop"
                    delay="2000" 
                    style="width:22px;height:22px;">
                </lord-icon> 
                Nom
            </span>
        </th>
        <th>
            <span class="icon-text">
                <lord-icon 
                    src="https://cdn.lordicon.com/jfhecnmz.json" 
                    trigger="loop"
                    delay="2000"
                    style="width:22px;height:22px;">
                </lord-icon> 
                Email
            </span>
        </th>
        <th>
            <span class="icon-text">
                <lord-icon 
                    src="https://cdn.lordicon.com/fpvaxfly.json" 
                    trigger="loop"
                    delay="2000"
                    style="width:22px;height:22px;">
                </lord-icon> 
                Téléphone
            </span>
        </th>
        <th>
            <span class="icon-text">
                <lord-icon
                    src="https://cdn.lordicon.com/umuwriak.json"
                    trigger="loop"
                    delay="2000"
                    style="width:22px;height:22px;">
                </lord-icon> 
                Actions
            </span>
        </th>
    </tr>


        <?php foreach ($contacts as $c): ?>
        <tr>
            <td><?= htmlspecialchars($c['first_name']) ?></td>
            <td><?= htmlspecialchars($c['last_name']) ?></td>
            <td><?= htmlspecialchars($c['email']) ?></td>
            <td><?= htmlspecialchars($c['phone']) ?></td>
            <td>
                <a href="edit.php?id=<?= $c['id'] ?>"><lord-icon
                    src="https://cdn.lordicon.com/qawxkplz.json"
                    trigger="loop"
                    delay="2000"
                    colors="primary:#3080e8"
                    style="width:35px;height:35px">
                </lord-icon> Modifier</a>

                <a href="delete.php?id=<?= $c['id'] ?>" class="delete" onclick="return confirmDelete();"><lord-icon
                    src="https://cdn.lordicon.com/xyfswyxf.json"
                    trigger="loop"
                    delay="2000"
                    state="morph-trash-full"
                    colors="primary:#e83a30"
                    style="width:35px;height:35px">
                </lord-icon> Supprimer</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>


<script>
function confirmDelete() {
    return confirm("Êtes-vous sûr de vouloir supprimer ce contact ?");
}
</script>

</body>
</html>
