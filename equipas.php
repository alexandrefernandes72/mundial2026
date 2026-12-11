<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title data-key="teams_page_title">Equipas - Mundial 2026</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/script.js" defer></script>
</head>
<body>

<header>
    <h1 data-key="teams_header_title">Seleções Participantes</h1>

    <div class="controls">
        <button id="toggle-theme">🌙 / ☀️</button>
        <button id="toggle-lang">PT / EN</button>
    </div>

    <nav>
        <ul>
            <li><a href="index.html" data-key="nav_home">Início</a></li>
            <li><a href="grupos.php" data-key="nav_groups">Grupos</a></li>
            <li><a href="estadios.html" data-key="nav_stadiums">Estádios</a></li>
            <li><a href="calendario.html" data-key="nav_schedule">Calendário</a></li>
            <li><a href="favoritos.html" data-key="nav_favorites">Favoritos</a></li>
            <li><a href="equipas.php" data-key="nav_teams">Equipas</a></li>
            <li><a href="about.html" data-key="nav_about">Sobre</a></li>
        </ul>
    </nav>
</header>


<main>

<section>
    <h2 data-key="teams_list_title">Seleções Apuradas</h2>
    <p data-key="teams_list_intro">
        Lista oficial das 48 seleções que participam no Mundial FIFA 2026.
    </p>
</section>

<section class="lista-equipas">
    <?php
    include "db.php";

    /* ANFITRIÕES */
    echo "<h2 data-key='hosts'>Anfitriões</h2>";
    echo "<ul>";

    $hosts = ["México", "Canadá", "Estados Unidos"];

    foreach ($hosts as $host) {

        $sql = "SELECT nome, translation_key FROM equipas WHERE nome='$host'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            if (!empty($row['translation_key'])) {
                echo "<li data-key='" . $row['translation_key'] . "'>" . $row['nome'] . "</li>";
            } else {
                echo "<li>" . $row['nome'] . "</li>";
            }
        }
    }

    echo "</ul>";

    /* RESTANTES POR CONFEDERAÇÃO */

    $confederacoes = ["UEFA","CONMEBOL","CONCACAF","AFC","CAF","OFC"];

    foreach ($confederacoes as $conf) {

        echo "<h2>$conf</h2>";
        echo "<ul>";

        $sql = "SELECT nome, translation_key FROM equipas
        WHERE confederacao='$conf' 
        AND nome NOT IN ('México','Canadá','Estados Unidos')
        ORDER BY nome";

        $result = $conn->query($sql);

        if ($result->num_rows > 0) {

            while($row = $result->fetch_assoc()) {
                if (!empty($row['translation_key'])) {
                    echo "<li data-key='" . $row['translation_key'] . "'>" . $row['nome'] . "</li>";
                } else {
                    echo "<li>" . $row['nome'] . "</li>";
                }
            }

        } else {
            echo "<li>Sem equipas</li>";
        }

        echo "</ul>";
    }

    $conn->close();
    ?>

</section>

</main>

<footer>
    <p data-key="footer_text">© 2026 - Mundial 2026</p>
    <p data-key="footer_disclaimer">
        Este site é um trabalho académico e não representa a FIFA ou qualquer entidade oficial.</p>
</footer>

</body>
</html>