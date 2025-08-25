<!DOCTYPE html>
<html lang="en" >
<head>
  <meta charset="UTF-8">
  <title>Modern Login Form</title>
  <link rel='stylesheet' href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css'>
<link rel='stylesheet' href='https://fonts.googleapis.com/css2?family=Poppins&amp;display=swap'><link rel="stylesheet" href="./style.css">

</head>
<body>
<!-- partial:index.partial.html -->
<form action="test.php" method="POST">
<div class="wrapper">
  <div class="login_box">
    <div class="login-header">
      
      <span>Inscriptions</span>
    </div>

    <div class="input_box">
      <input type="text" id="Nom" name="Nom" class="input-field" required>
      <label for="Nom"  class="label">Nom</label>
      <i class="bx bx-user icon"></i>
    </div>

    <div class="input_box">
      <input type="text" id="Prenom" name="Prenom" class="input-field" required>
      <label for="Prenom"  class="label">Prenom</label>
      <i class="bx bx-lock-alt icon"></i>
    </div>
    <div class="input_box">
      <input type="date" id="Anne_naissance" name="Anne_naissance"  class="input-field" required>
      <label for="Anne_naissance" class="label"> Anne de naissance </label>
      <i class="bx bx-user icon"></i>
    </div>

    <div class="input_box">
      <input type="text" id="Lieu_naissance" name="Lieu_naissance" class="input-field" required>
      <label for="Lieu_naissance"  class="label">Lieu de naissance</label>
      <i class="bx bx-lock-alt icon"></i>
    </div>
    <div class="input_box">
      <input type="tel" id="Contact"  name="Contact" class="input-field" required>
      <label for="Contact"  class="label">Contact</label>
      <i class="bx bx-lock-alt icon"></i>
    </div>

    <div class="remember-forgot">
      <div class="remember-me">
        <input type="checkbox" id="remember">
        <label for="remember">se souvenir</label>
      </div>

      <div class="forgot">
        <a href="#">Mots de passe oublier?</a>
      </div>
    </div>

    <div class="input_box">
      <input type="submit" class="input-submit" value="Login">
    </div>

    <div class="register">
      <span>Pas de compte ? <a href="#">Enregistrer</a></span>
    </div>
  
  </div>
</div>
</form>
<!-- partial -->
  
</body>
</html>
