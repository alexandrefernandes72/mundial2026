<?php
include "db.php";

$mensagem = "";
$erro = "";

if (isset($_GET["sucesso"])) {
    $mensagem = "Registo inserido com sucesso.";
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nome = trim($_POST["nome"]);
    $grupo = trim($_POST["grupo"]);
    $ranking = intval($_POST["ranking"]);
    $participacoes = intval($_POST["participacoes"]);
    $confederacao = trim($_POST["confederacao"]);
    $translation_key = trim($_POST["translation_key"]);

    $grupos_validos = ["A","B","C","D","E","F","G","H","I","J","K","L"];
    $confederacoes_validas = ["AFC","CAF","CONCACAF","CONMEBOL","OFC","UEFA"];

    if ($nome === "" || $grupo === "" || $confederacao === "") {

        $erro = "Os campos nome, grupo e confederação são obrigatórios.";

    } elseif (!in_array($grupo, $grupos_validos)) {

        $erro = "Grupo inválido. Use apenas grupos de A a L.";

    } elseif (!in_array($confederacao, $confederacoes_validas)) {

        $erro = "Confederação inválida.";

    } else {

        /*
            Se a chave de tradução for preenchida,
            verificar se já existe associada a outra seleção.
        */
        if ($translation_key !== "") {

            $sql_check = "SELECT id FROM equipas WHERE translation_key = ?";
            $stmt_check = $conn->prepare($sql_check);

            if ($stmt_check) {

                $stmt_check->bind_param("s", $translation_key);
                $stmt_check->execute();

                $result_check = $stmt_check->get_result();

                if ($result_check->num_rows > 0) {
                    $erro = "Erro: essa chave de tradução já está associada a outra seleção.";
                }

                $stmt_check->close();

            } else {
                $erro = "Erro na verificação da chave de tradução: " . $conn->error;
            }
        }

        /*
            Só insere se não tiver ocorrido erro na validação
            nem na verificação da chave de tradução.
        */
        if ($erro === "") {

            $sql = "INSERT INTO equipas 
                    (nome, grupo_id, ranking, participacoes, confederacao, translation_key)
                    VALUES (?, ?, ?, ?, ?, ?)";

            $stmt = $conn->prepare($sql);

            if ($stmt) {

                $stmt->bind_param(
                    "ssiiss",
                    $nome,
                    $grupo,
                    $ranking,
                    $participacoes,
                    $confederacao,
                    $translation_key
                );

                try {

                    if ($stmt->execute()) {
                        header("Location: backoffice.php?sucesso=1");
                        exit;
                    }

                } catch (mysqli_sql_exception $e) {

                    if ($e->getCode() == 1062) {
                        $erro = "Erro: já existe uma seleção com esse nome.";
                    } else {
                        $erro = "Erro ao inserir registo: " . $e->getMessage();
                    }
                }

                $stmt->close();

            } else {
                $erro = "Erro na preparação da query: " . $conn->error;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Backoffice - Mundial 2026</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/script.js" defer></script>
</head>

<body>

<header>
    <h1>Backoffice - Gestão de Seleções</h1>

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
        <h2>Inserir novo registo de seleção</h2>

        <p>
            Esta página permite inserir novos registos completos na base de dados, demonstrando a funcionalidade de gestão de dados no lado do servidor.
        </p>

        <?php if ($mensagem !== ""): ?>
            <p style="color: green; font-weight: bold;">
                <?php echo $mensagem; ?>
            </p>
        <?php endif; ?>

        <?php if ($erro !== ""): ?>
            <p style="color: red; font-weight: bold;">
                <?php echo $erro; ?>
            </p>
        <?php endif; ?>

        <form method="POST">

            <label for="nome">Nome da seleção:</label><br>
            <input type="text" id="nome" name="nome" required>
            <br><br>

            <label for="grupo">Grupo:</label><br>
            <select id="grupo" name="grupo" required>
                <option value="">Selecionar grupo</option>
                <option value="A">Grupo A</option>
                <option value="B">Grupo B</option>
                <option value="C">Grupo C</option>
                <option value="D">Grupo D</option>
                <option value="E">Grupo E</option>
                <option value="F">Grupo F</option>
                <option value="G">Grupo G</option>
                <option value="H">Grupo H</option>
                <option value="I">Grupo I</option>
                <option value="J">Grupo J</option>
                <option value="K">Grupo K</option>
                <option value="L">Grupo L</option>
            </select>
            <br><br>

            <label for="ranking">Ranking FIFA:</label><br>
            <input type="number" id="ranking" name="ranking" min="1" required>
            <br><br>

            <label for="participacoes">Participações em Mundiais:</label><br>
            <input type="number" id="participacoes" name="participacoes" min="0" required>
            <br><br>

            <label for="confederacao">Confederação:</label><br>
            <select id="confederacao" name="confederacao" required>
                <option value="">Selecionar confederação</option>
                <option value="AFC">AFC</option>
                <option value="CAF">CAF</option>
                <option value="CONCACAF">CONCACAF</option>
                <option value="CONMEBOL">CONMEBOL</option>
                <option value="OFC">OFC</option>
                <option value="UEFA">UEFA</option>
            </select>
            <br><br>

            <label for="translation_key">Chave de tradução:</label><br>
            <input type="text" id="translation_key" name="translation_key" placeholder="ex: team_por (opcional)">
            <br><br>

            <button type="submit">Inserir registo</button>

        </form>
    </section>

</main>

<footer>
    <p data-key="footer_text">© 2026 - Mundial 2026</p>
    <p data-key="footer_disclaimer">
        Este site é um trabalho académico e não representa a FIFA ou qualquer entidade oficial.
    </p>
</footer>

</body>
</html>

<?php
$conn->close();
?>