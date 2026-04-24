<?php
require_once "../includes/functions.php";
$id = $_GET['id']?? null;
$contact = getContact($id);
$message = "";

if (!empty($_POST)) {
    $validation = validateContact($_POST);
    if ($validation === true) {
        updateContact($id, $_POST);
        header("Location: index.php");
        exit;
    } else {
        $message = $validation;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Contact</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.lordicon.com/lordicon.js"></script>
    <link rel="icon" type="image/x-icon" href="icon.png">    
    <link rel="stylesheet" href="style.css">
</head>
<body>



<form method="POST" class="contact-form">
<h1 class="form-title">
    <lord-icon 
        src="https://cdn.lordicon.com/hqkfqrrm.json" 
        trigger="loop"
        delay="2000"
        colors="primary:#17171c,secondary:#66a1ee,tertiary:#3080e8"
        style="width:40px;height:40px;vertical-align:middle;margin-right:5px;">
    </lord-icon>
    MODIFIER UN CONTACT
</h1>

    <div class="input-group">
        <label for="prenom">
            <lord-icon src="https://cdn.lordicon.com/spzqjmbt.json" trigger="loop" delay="2000" style="width:22px;height:22px;vertical-align:middle;margin-right:5px;"></lord-icon>
            Prénom
        </label>
        <input type="text" id="prenom" name="first_name" value="<?= $contact['first_name'] ?? '' ?>" placeholder="Entrez le prénom">
    </div>

    <div class="input-group">
        <label for="nom">
            <lord-icon src="https://cdn.lordicon.com/spzqjmbt.json" trigger="loop" delay="2000" style="width:22px;height:22px;vertical-align:middle;margin-right:5px;"></lord-icon>
            Nom
        </label>
        <input type="text" id="nom" name="last_name" value="<?= $contact['last_name'] ?? '' ?>" placeholder="Entrez le nom">
    </div>

    <div class="input-group">
        <label for="email">
            <lord-icon src="https://cdn.lordicon.com/jfhecnmz.json" trigger="loop" delay="2000" style="width:22px;height:22px;vertical-align:middle;margin-right:5px;"></lord-icon>
            Email
        </label>
        <input type="email" id="email" name="email" value="<?= $contact['email'] ?? '' ?>" placeholder="exemple@mail.com">
    </div>

    <div class="input-group">
        <label for="tel">
            <lord-icon src="https://cdn.lordicon.com/fpvaxfly.json" trigger="loop" delay="2000" style="width:22px;height:22px;vertical-align:middle;margin-right:5px;"></lord-icon>
            Téléphone
        </label>
        <input type="tel" id="tel" name="phone" value="<?= $contact['phone'] ?? '' ?>" placeholder="06 00 00 00 00">
    </div>
    
<div class="button-container">
  <button type="submit" class="btn">Enregistrer</button>
  
  <a href="index.php" class="icon-btn">
    <lord-icon
        src="https://cdn.lordicon.com/ntjwyxgv.json"
        trigger="loop"
        delay="2000"
        style="width:50px;height:50px">
    </lord-icon>
  </a>
</div>
</form>

</body>
</html>