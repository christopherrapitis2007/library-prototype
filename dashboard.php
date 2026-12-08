
<?php require 'check.php'; ?>

<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Δημοτική Βιβλιοθήκη</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header class="site-header">
        <div class="logo">📚 Βιβλιοθήκη</div>
        <nav class="nav-links">
            <span class="user-name">👤 <?php echo htmlspecialchars($_SESSION['username']); ?></span>
            <a href="logout.php" class="btn">Αποσύνδεση</a>
        </nav>
    </header>

    <main class="container dashboard">
        <h1>Καλώς ήρθες, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>

        <?php if ($_SESSION['role_id'] == 1): ?>
            <!-- Μενού Μέλους -->
            <p>Ρόλος: Μέλος</p>
            <div class="menu">
                <a href="my_reservations.php">📌 Οι κρατήσεις μου</a>
                <a href="my_loans.php">📚 Οι δανεισμοί μου</a>
            </div>
        <?php else: ?>
            <!-- Μενού Βιβλιοθηκονόμου -->
            <p>Ρόλος: Βιβλιοθηκονόμος</p>
            <div class="menu">
                <a href="manage_books.php">📖 Διαχείριση βιβλίων</a>
                <a href="manage_loans.php">🔄 Διαχείριση δανεισμών</a>
            </div>
        <?php endif; ?>
    </main>

</body>
</html>
