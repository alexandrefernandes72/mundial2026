<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title data-key="groups_page_title">Grupos - Mundial 2026</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/script.js" defer></script>

</head>

<body>

<header>
    <h1 data-key="groups_header_title">Grupos do Mundial 2026</h1>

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
        <h2 data-key="groups_intro_title">Distribuição das Seleções</h2>
        <p data-key="groups_intro_text">
            O Mundial 2026 contará com 48 seleções distribuídas por 12 grupos, cada um composto por quatro equipas.
        </p>
    </section>

    <?php
    include "db.php";

    $grupos = ["A","B","C","D","E","F","G","H","I","J","K","L"];

    foreach ($grupos as $grupo) {

        echo "<section class='grupo'>";
        $key = "calendar_group_" . strtolower($grupo) . "_title";
        echo "<h2 data-key='$key'>Grupo $grupo</h2>";


        echo "<table class='tabela-grupo-info'>";
        
        echo "<colgroup>
                <col style='width:55%'>
                <col style='width:22.5%'>
                <col style='width:22.5%'>
            </colgroup>";

        echo "<tr>
                <th data-key='group_team'>Equipa</th>
                <th data-key='group_ranking'>Ranking FIFA</th>
                <th data-key='group_appearances'>Participações em Mundiais</th>
            </tr>";

        $sql = "SELECT nome, ranking, participacoes, translation_key
            FROM equipas 
            WHERE grupo_id='$grupo' 
            ORDER BY nome";

        $result = $conn->query($sql);

        if ($result->num_rows > 0) {

            while($row = $result->fetch_assoc()) {

                echo "<tr>";
                if (!empty($row['translation_key'])) {
                    echo "<td data-key='" . $row['translation_key'] . "'>" . $row['nome'] . "</td>";
                } else {
                    echo "<td>" . $row['nome'] . "</td>";
                }
                echo "<td>" . $row['ranking'] . "</td>";
                echo "<td>" . $row['participacoes'] . "</td>";
                echo "</tr>";
            }

        } else {
            echo "<tr><td colspan='2'>Sem equipas</td></tr>";
        }

        echo "</table>";
        echo "</section>";
    }

    $conn->close();
    ?>

</main>

<footer>
    <p data-key="footer_text">© 2026 - Mundial 2026</p>
    <p data-key="footer_disclaimer">
        Este site é um trabalho académico e não representa a FIFA ou qualquer entidade oficial.</p>
</footer>

</body>
</html>