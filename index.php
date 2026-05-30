<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>TO-DO LIST</title>
</head>
<body id='body'>
    <h1>TO-DO LIST</h1>
    <div><h1>Connexion</h1></div><br> <br>
    <div>
        <form action="loginPost.php">
            <label for="mail">Mail : </label><br>
            <input type="text" name="mail" maxlength="50" > <br><br>

            <label for="pwd">Mot de passe : </label><br>
            <input type="password" name="pwd" maxlength="50" ><br> <br>

            <input class="button" type="submit" value="Se connecter"/>
        </form>
    </div> <br><br>
    <div id="theme">
        <input type="radio" name="0" value="light" id="light">
        <label for="light">Clair</label>

        <input type="radio" name="0" value="dark" id="dark">
        <label for="dark">Obscur</label>

    </div>

    
</body>
<script src="index.js"></script>
</html>