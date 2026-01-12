<?php
// Récupérer les données du formulaire en toute sécurité
$nom = isset($_POST['nom']) ? htmlspecialchars($_POST['nom']) : '';
$prenom = isset($_POST['prenom']) ? htmlspecialchars($_POST['prenom']) : '';
$email = isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '';
$codepostal = isset($_POST['codepostal']) ? htmlspecialchars($_POST['codepostal']) : '';
$projet = isset($_POST['projet']) ? htmlspecialchars($_POST['projet']) : '';
$moto = isset($_POST['moto']) ? htmlspecialchars($_POST['moto']) : '';
$newsletter = isset($_POST['newsletter']) ? htmlspecialchars($_POST['newsletter']) : '';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmation</title>
    <style>
        body {
            font-family: 'Montserrat', sans-serif;
            background-color: #f9f9f9;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            flex-direction: column;
            padding: 50px;
        }

        h1 {
            text-align: center;
            color: #1E2E7C;
        }

        .infos {
            margin-top: 30px;
            font-size: 18px;
            color: #003145;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
            background-color: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
        }

        .infos p {
            margin: 10px 0;
        }
    </style>
</head>
<body>

    <h1>Merci pour votre soumission !</h1>

    <div class="infos">
        <p><strong>Nom :</strong> <?= $nom ?></p>
        <p><strong>Prénom :</strong> <?= $prenom ?></p>
        <p><strong>Email :</strong> <?= $email ?></p>
        <p><strong>Code postal :</strong> <?= $codepostal ?></p>
        <p><strong>Votre projet :</strong> <?= $projet ?></p>
        <p><strong>Possédez-vous une moto ? :</strong> <?= $moto ?></p>
        <p><strong>Newsletter :</strong> <?= $newsletter ?></p>
    </div>

</body>
</html>
