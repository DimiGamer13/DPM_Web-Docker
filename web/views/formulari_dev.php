<?php include 'header.php'; ?>

<h2>Nou Desenvolupador</h2>
<form action="../actions/desar_dev.php" method="POST">
    <p>Nom: <input type="text" name="nom" required></p>
    <p>Pais: <input type="text" name="pais" required></p>
    <button type="submit">Afegir</button>
</form>

<?php include 'footer.php'; ?>
