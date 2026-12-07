<?php
$conn = new mysqli("localhost", "root", "", "zgloszenia");
if ($conn->connect_error) {
    die("Błąd połączenia: " . $conn->connect_error);
}   
?>


<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>ZGŁOSZENIA</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>

<header>
    <h1>Zgłoszenia wydarzeń</h1>
</header>

<main>
<section class="lewa">
    <h2>Personel</h2>
    <form action="#" method="POST">
        <label>
            <input type="radio" name="personel" value="Policjant" checked>
            Policjant

            <input type="radio" name="personel" value="Ratownik">
            Ratownik

            <button name="submit">Pokaż</button>
        </label>
    </form>
    <?php
    if (isset($_POST['submit'])) {
        $work = $_POST['personel'];
        echo "<h3>Wybrano opcję: $work</h3>";
    }
    ?>
    <table>
        <tr>
            <th>Id:</th>
            <th>Imie:</th>
            <th>Nazwisko:</th>
        </tr>
        <?php
        if (isset($_POST['submit'])) {
            $work = $_POST['personel'];
            $sql = "SELECT * FROM personel WHERE status = '$work'";
            $result = mysqli_query($conn, $sql);

            if (!$result) {
                die(mysqli_error($conn));
            }

            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $row['id'] . "</td>";
                echo "<td>" . $row['imie'] . "</td>";
                echo "<td>" . $row['nazwisko'] . "</td>";
                echo "</tr>";
            }
        }
        ?>
    </table>
</section>


    <section class="prawa">
        <h2>Nowe zgłoszenie</h2>

        <ol>
            <li>Wypadek drogowy</li>
            <li>Pożar</li>
            <li>Kolizja</li>
        </ol>

        <form action="#" method="POST">
            <label for="id_osoby">
                Wybierz id osoby z listy:
            </label>

            <input type="number" name="id_osoby" id="id_osoby">

            <button>Dodaj zgłoszenie</button>
        </form>
    </section>
</main>

<footer>
    <p>Stronę wykonał: Aleksander Rzeźnik</p>
</footer>

</body>
</html>
