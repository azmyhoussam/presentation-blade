<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <header class="header">
        <h1>Gestion des etudients</h1>
        <ul>
            <li>Home</li>
            <li>Contact</li>
        </ul>
    </header>
    
    <main class="main">
        {{$slot}}
    </main>

    <footer class="footer">
      <p>2026 - Gestion des Étudiants</p>
      <p>Tous droits réservés.</p>
    </footer>
 
</body>
</html>