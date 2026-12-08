<?php
// Σελίδα σύνδεσης χρήστη
session_start();
require 'db.php';

$error = '';
 $email = '';

// Τρέχει μόνο όταν πατηθεί το κουμπί
if($_SERVER['REQUEST_METHOD']==='POST'){
    $email=trim($_POST['email']);
    $password=$_POST['password'];
    if($email==='' || $password===''){
        $error='Συμπλήρωσε email  και κωδικό.';
    }else{
      $check=$pdo->prepare('SELECT *  from users WHERE  email=? ');
   $check->execute([$email]);
   $user=$check->fetch();
   if($user && password_verify($password,$user['password_hash'])){
       $_SESSION['user_id']=$user['id'];
       $_SESSION['username']=$user['username'];
       $_SESSION['role_id']=$user['role_id'];
       header('Location:dashboard.php');
       exit;
   }else{
       $error = 'Λάθος email ή κωδικός.';
   }
    }


}
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Σύνδεση | Δημοτική Βιβλιοθήκη</title>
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
        <h1>Σύνδεση</h1>

        <?php if ($error !== ''): ?>
            <div class="alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form action="login.php" method="post" id="loginForm" novalidate>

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

            <button type="submit" class="btn">Σύνδεση</button>
        </form>

        <p class="form-alt">Δεν έχεις λογαριασμό; <a href="register.php">Εγγραφή</a></p>
    </main>

    <footer class="site-footer">
        <p>&copy; 2026 Δημοτική Βιβλιοθήκη</p>
    </footer>

    <script src="login.js"></script>
</body>
</html>
