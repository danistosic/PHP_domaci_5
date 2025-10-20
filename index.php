<!DOCTYPE html>
<head>
    <meta charset="UTF-8">
    <title>Provjera imena</title>
</head>
<body>
    <form method="post" action="">
        <input type="text" name="ime" list="imena" placeholder="Unesite ime">
        <datalist id="imena">
            <option value="Toma">
            <option value="Petar">
            <option value="Marko">
        </datalist>
        <button type="submit">Provjeri</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $ime = strtolower(trim($_POST["ime"]));

        if (strlen($ime) < 3) {
            echo "<p>Ime mora imati najmanje 3 karaktera.</p>";
        } else {
            $dozvoljena_imena = ["toma", "petar", "marko"];

            if (in_array($ime, $dozvoljena_imena)) {
                echo "<p>Uspjesno ste unijeli ime.</p>";
            } else {
                echo "<p>Nismo pronasli ime u listi korisnika.</p>";
            }
        }
    }
    ?>
</body>
</html>

