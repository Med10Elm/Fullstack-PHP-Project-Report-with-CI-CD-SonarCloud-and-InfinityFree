<?php
require_once "../includes/functions.php";
$message = "";

if (!empty($_POST)) {
    $validation = validateContact($_POST);
    if ($validation === true) {
        addContact($_POST);
        $message = "Le contact a été ajouté avec succès !"; 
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
    <title>Contact Form</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.8/css/line.css">
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/x-icon" href="icon.png">
    <script src="https://cdn.lordicon.com/lordicon.js"></script>

</head>

<body>

<form method="POST" class="contact-form">
<?php if (!empty($message)): ?>
    <div id="form-message" class="form-message <?php echo ($message == "Le contact a été ajouté avec succès !") ? 'success' : 'error'; ?>">
        <?php echo $message; ?>
    </div>
<?php endif; ?>

    </div>

<script>
    window.addEventListener('DOMContentLoaded', () => {
        const message = document.getElementById('form-message');
        
            if (message) {
                setTimeout(() => {
                    message.classList.add('show');
                }, 100);

                setTimeout(() => {
                    message.classList.add('fade-out');
                    setTimeout(() => message.remove(), 1000);
                }, 5000);
            }

    });
</script>



<h1 class="form-title">
    <lord-icon 
        src="https://cdn.lordicon.com/zvjfabig.json" 
        trigger="loop"
        delay="2000"
        style="width:40px;height:40px;vertical-align:middle;margin-right:5px;">
    </lord-icon>
    AJOUTER UN CONTACT
</h1>

<div class="input-group">
    <label for="prenom">
        <lord-icon
            src="https://cdn.lordicon.com/spzqjmbt.json" 
            trigger="loop"
            delay="2000"
            style="width:22px;height:22px;vertical-align:middle;margin-right:5px;">
        </lord-icon>
        Prénom
    </label>
    <input type="text" id="prenom" name="first_name" placeholder="Entrez le prénom">
</div>


<div class="input-group">
    <label for="nom">
        <lord-icon 
            delay="2000"
            src="https://cdn.lordicon.com/spzqjmbt.json"
            trigger="loop"
            style="width:22px;height:22px;vertical-align:middle;margin-right:5px;">
        </lord-icon>
        Nom
    </label>
    <input type="text" id="nom" name="last_name" placeholder="Entrez le nom">
</div>

<div class="input-group">
    <label for="email">
        <lord-icon 
            delay="2000"
            src="https://cdn.lordicon.com/jfhecnmz.json" 
            trigger="loop" 
            style="width:22px;height:22px;vertical-align:middle;margin-right:5px;">
        </lord-icon>
        Email
    </label>
    <input type="email" id="email" name="email" placeholder="exemple@mail.com">
</div>

<div class="input-group">
    <label for="tel">
        <lord-icon 
            src="https://cdn.lordicon.com/fpvaxfly.json" 
            delay="2000"
            trigger="loop" 
            style="width:22px;height:22px;vertical-align:middle;margin-right:5px;">
        </lord-icon>
        Téléphone
    </label>
    <input type="tel" id="tel" name="phone" placeholder="06 00 00 00 00">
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
