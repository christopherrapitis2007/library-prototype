<?php
// ===== Σελίδα εγγραφής =====
require 'db.php';
$errors=[];
$success = '';
$username = '';
$email = '';

if($_SERVER['REQUEST_METHOD']==='POST'){
    $username=trim($_POST['username']);
    $password=$_POST['password'];
     $email=trim($_POST['email']);
     $password_confirm=$_POST['password_confirm'];
     $role_id=$_POST['role_id'];
     $reg_code=trim($_POST['reg_code']);
     if(strlen($username)<3){
        $errors[]='Μη αποδεκτό username';
     }
      if(strlen($password)<8){
        $errors[]='Ο κωδικός πρέπει να έχει τουλάχιστον 8 χαρακτήρες';
     }
  if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
        $errors[]='Μη έγκυρο email';
  }
  if($password !==$password_confirm){
    $errors[]='Οι κωδικοί δεν ταιριάζουν';
  }
  if($role_id!=='1' && $role_id!=='2'){
     $errors[]='Διάλεξε ρόλο';
  }
  if($role_id==='1' && $reg_code!=='MEMB2026'){
    $errors[]='Λάθος κωδικός εγγραφής';
  }

  if($role_id==='2' && $reg_code!=='LIBR2026'){
    $errors[]='Λάθος κωδικός εγγραφής';
  }

  //Απο την στιγμή που δεν υπάρχει καποιο error τοτε 
  //ρωτάει τη βάση αν υπάρχει ήδη χρήστης με το ίδιο email ή το ίδιο username.
  // Αν υπάρχει, προσθέτει λάθος και η εγγραφή δεν θα γίνει.
  if(empty($errors)){
    $check=$pdo->prepare('SELECT username from users WHERE email=? OR  username=?'); //Δείξε μου το username του χρήστη που έχει αυτό το email ή αυτό το username.
$check->execute([$email, $username]);  //Βάζει τις τιμές στα ?
    if($check ->fetch()){
        $errors[]='Το email ή το username υπάρχει ήδη.';
    }
  }
  if(empty($errors)){
    $hash=password_hash($password,PASSWORD_DEFAULT);
    $check=$pdo->prepare('INSERT INTO users(username,email,password_hash,role_id) Values(?,?,?,?)');
    $check->execute([$username,$email,$hash,$role_id]);
    $success='Η εγγραφή ολοκληρώθηκε! Μπορείς να συνδεθείς.';
    $username='';
    $email='';
  }
}

?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Εγγραφή | Δημοτική Βιβλιοθήκη</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header class="site-header">
        <div class="logo">📚 Βιβλιοθήκη</div>
        <nav class="nav-links">
            <a href="index.php">Αρχική</a>
            <a href="login.php">Σύνδεση</a>
            <a href="register.php" class="btn">Εγγραφή</a>
        </nav>
    </header>

    <main class="form-box">
        <h1>Εγγραφή</h1>

        <!-- Λάθη από την PHP -->
        <?php foreach ($errors as $error): ?>
            <div class="alert-error"><?php echo $error; ?></div>
        <?php endforeach; ?>

        <!-- Μήνυμα επιτυχίας -->
        <?php if ($success !== ''): ?>
            <div class="alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <form action="register.php" method="post" id="registerForm" novalidate>

            <div class="form-group">
                <label for="username">Username</label>
                <input class="field" type="text" id="username" name="username"
                       value="<?php echo htmlspecialchars($username); ?>">
                <span class="field-error" id="username-error"></span>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input class="field" type="email" id="email" name="email"
                       value="<?php echo htmlspecialchars($email); ?>">
                <span class="field-error" id="email-error"></span>
            </div>

            <div class="form-group">
                <label for="password">Κωδικός</label>
                <input class="field" type="password" id="password" name="password">
                <span class="field-error" id="password-error"></span>
            </div>

            <div class="form-group">
                <label for="password_confirm">Επιβεβαίωση κωδικού</label>
                <input class="field" type="password" id="password_confirm" name="password_confirm">
                <span class="field-error" id="password_confirm-error"></span>
            </div>

            <div class="form-group">
                <label for="role_id">Ρόλος</label>
                <select class="field" id="role_id" name="role_id">
                    <option value="">-- Επιλέξτε --</option>
                    <option value="1">Μέλος</option>
                    <option value="2">Βιβλιοθηκονόμος</option>
                </select>
                <span class="field-error" id="role_id-error"></span>
            </div>

            <div class="form-group">
                <label for="reg_code">Κωδικός εγγραφής</label>
                <input class="field" type="text" id="reg_code" name="reg_code">
                <span class="field-error" id="reg_code-error"></span>
            </div>

            <button type="submit" class="btn">Εγγραφή</button>
        </form>

        <p class="form-alt">Έχεις ήδη λογαριασμό; <a href="login.php">Σύνδεση</a></p>
    </main>

    <footer class="site-footer">
        <p>&copy; 2026 Δημοτική Βιβλιοθήκη</p>
    </footer>

    <script src="register.js"></script>
</body>
</html>