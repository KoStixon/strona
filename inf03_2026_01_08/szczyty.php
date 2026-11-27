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
            $id = $_GET['id'];
            $q = "SELECT s.plik, s.nazwa, s.wysokosc, s.pasmo, o.opis FROM szczyty s INNER JOIN opis o ON s.id = o.szczyty_id WHERE s.id = $id;";
            $res = mysqli_query($db, $q);
            $row = mysqli_fetch_array($res);

            echo "<img src='$row[0]' alt='$row[1]'>";
            echo "<h2>$row[1]</h2>";
            echo "<h3>wysokość: $row[2] metrów n.p.m</h3>";
            echo "<h3>pasmo górskie: $row[3]</h3>";
            echo "<p>$row[4]</p>";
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