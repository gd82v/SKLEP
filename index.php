<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sklep papierniczy</title>
    <link rel="stylesheet" href="styl24.css">
</head>
<body>
    <section id="baner">
        <h1>W naszym sklepie internetowym kupisz najtaniej</h1>
    </section>
    <section id="lewy">
        <h3>Promocja 15% obejmuje artykuły:</h3>
            <?php
            $con = mysqli_connect('localhost', 'root', '', 'sklep');
            $query = mysqli_query($con, "SELECT nazwa FROM towary WHERE promocja = 1;");

            echo("<ul>");
            while ($wynik = mysqli_fetch_array($query)){
                echo"<li>".$wynik["nazwa"]."</li>";
            }
            echo("</lu>");
            
            mysqli_close($con);
            ?>
    </section>
    <section id="srodkowy">
        <h3>Cena wybranego artykułu w promocji</h3>
        <form method="post">
            <select name="towary">
                <option value="7">Gumka do mazania</option>
                <option value="8">Cienkopis</option>
                <option value="9">Pisaki 60 szt.</option>
                <option value="10">Markiery 4 szt.</option>
                <label for="przycisk">
                <input type="submit" value="WYBIERZ" name="przycisk">
                </label>
            </select>
        </form>

        <?php
            $con = mysqli_connect('localhost', 'root', '', 'sklep');

            if (isset($_POST["przycisk"])){
                $id = $_POST["towary"];
                $query = mysqli_query($con, "SELECT cena FROM towary WHERE id = '$id';");
                $wynik = mysqli_fetch_array($query);

                echo"<br> Cena promocji wynosi: ". round($wynik['cena'] * 0.85, 2);
           
            };
 
            mysqli_close($con);

        ?>
    </section>
    <section id="prawy">
        <h3>Kontakt</h3>
        <p>telefon: 123 123 123 <br> e-mail: <a href="mailto:bok@sklep.pl">bok@sklep.pl</a></p>
        <img src="promocja.png" alt="promocja">
    </section>
    <section id="stopka">
        <h4>Autorka strony: ***********</h4>
    </section>
</body>
</html>