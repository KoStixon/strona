<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Korona gór polskich</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header>
        <section id="header1">
            <img src="logo.png" alt="logo">
        </section>
        <section id="header2">
            <h1>Korona Gór Polskich</h1>
        </section>
    </header>
    <main>
        <?php 
            $db = mysqli_connect("localhost", "root", "", "korona");
            $q = "SELECT id, nazwa FROM szczyty ORDER BY wysokosc DESC;";
            $res = mysqli_query($db, $q);

            while ($row = mysqli_fetch_array($res)) {
                echo "<span><a href='szczyty.php?id={$row[0]}'>$row[1]</a></span>";
            }
        ?>
    </main>
    <section id="section">
        <?php 
            $q = "SELECT plik, nazwa FROM szczyty LIMIT 10;";
            $res = mysqli_query($db, $q);

            while ($row = mysqli_fetch_array($res)) {
                echo "<img class='miniatury' src='$row[0]' alt='$row[1]'>";
            }

            mysqli_close($db);
        ?>
    </section>
    <footer>
        <section id="footer1">
            <h3>Kontakt</h3>
            <ul>
                <li>Zadzwoń do nas: 111 222 333</li>
                <li><a href="mailto:korona@gory.pl">Napisz do nas</a></li>
            </ul>
        </section>
        <section id="footer2">
            <h3>&copy; Wykonane przez: Kostusia</h3>
        </section>
    </footer>
</body>
</html>