<?php


global $connexion;
include 'connexion.php';



if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];
    $sql = " select COUNT(*) AS count from user WHERE mail = '$email' and password = '$password' ";
    $req = $connexion->query($sql);
    $row = $req->fetch(PDO::FETCH_ASSOC);

    if ($row['count']>0){

        echo '<script>alert("Login successful! Redirecting to Home...");</script>';
        header('Location: ../vue/dashboard.php');
        exit();

    } else {
        echo '<script>alert("Invalid email or password.");</script>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="views/style/Home.css">
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h2 class="text-center">Login</h2>
            <form action="login.php" method="post">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <button name="login" type="submit" class="btn btn-primary">Connexion</button>
            </form>
            <div class="text-center mt-3">
                <p>Pas encore de compte ? <a href="views/client/addC.php">Créer un compte</a></p>
            </div>

        </div>
    </div>
</div>
</body>
</html>
