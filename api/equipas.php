<?php
include("../db.php");

header("Content-Type: application/json; charset=UTF-8");

$method = $_SERVER["REQUEST_METHOD"];

/*
    ============================================================
    GET — Consultar equipas
    ============================================================

    Exemplos:
    api/equipas.php
    api/equipas.php?id=1
    api/equipas.php?grupo=K
    api/equipas.php?confederacao=UEFA
*/

if ($method === "GET") {

    $conditions = array();

    if (isset($_GET["id"]) && $_GET["id"] !== "") {
        $id = intval($_GET["id"]);
        $conditions[] = "id = $id";
    }

    if (isset($_GET["grupo"]) && $_GET["grupo"] !== "") {
        $grupo = $conn->real_escape_string($_GET["grupo"]);
        $conditions[] = "grupo_id = '$grupo'";
    }

    if (isset($_GET["confederacao"]) && $_GET["confederacao"] !== "") {
        $confederacao = $conn->real_escape_string($_GET["confederacao"]);
        $conditions[] = "confederacao = '$confederacao'";
    }

    $where = "";

    if (count($conditions) > 0) {
        $where = "WHERE " . implode(" AND ", $conditions);
    }

    $sql = "SELECT 
                id,
                nome,
                grupo_id,
                ranking,
                participacoes,
                confederacao,
                translation_key
            FROM equipas
            $where
            ORDER BY grupo_id, nome";

    $result = $conn->query($sql);

    $equipas = array();

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $equipas[] = $row;
        }
    }

    echo json_encode($equipas, JSON_UNESCAPED_UNICODE);
}

/*
    ============================================================
    PUT — Atualizar dados de uma equipa
    ============================================================

    Exemplo JSON:
    {
        "nome": "Portugal",
        "ranking": 6,
        "participacoes": 8
    }

    Também se pode usar:
    {
        "id": 1,
        "ranking": 10
    }
*/

elseif ($method === "PUT") {

    $data = json_decode(file_get_contents("php://input"), true);

    if (!$data) {
        http_response_code(400);
        echo json_encode(
            array("erro" => "Pedido inválido. Envie dados em formato JSON."),
            JSON_UNESCAPED_UNICODE
        );
        exit;
    }

    if (!isset($data["id"]) && !isset($data["nome"])) {
        http_response_code(400);
        echo json_encode(
            array("erro" => "Indique o id ou o nome da equipa a atualizar."),
            JSON_UNESCAPED_UNICODE
        );
        exit;
    }

    $updates = array();

    if (isset($data["ranking"])) {
        $ranking = intval($data["ranking"]);
        $updates[] = "ranking = $ranking";
    }

    if (isset($data["participacoes"])) {
        $participacoes = intval($data["participacoes"]);
        $updates[] = "participacoes = $participacoes";
    }

    if (isset($data["confederacao"])) {
        $confederacao = $conn->real_escape_string($data["confederacao"]);
        $updates[] = "confederacao = '$confederacao'";
    }

    if (isset($data["translation_key"])) {
        $translation_key = $conn->real_escape_string($data["translation_key"]);
        $updates[] = "translation_key = '$translation_key'";
    }

    if (count($updates) === 0) {
        http_response_code(400);
        echo json_encode(
            array("erro" => "Nenhum campo para atualizar. Use ranking, participacoes, confederacao ou translation_key."),
            JSON_UNESCAPED_UNICODE
        );
        exit;
    }

    if (isset($data["id"])) {
        $id = intval($data["id"]);
        $where = "id = $id";
    } else {
        $nome = $conn->real_escape_string($data["nome"]);
        $where = "nome = '$nome'";
    }

    $sql = "UPDATE equipas SET " . implode(", ", $updates) . " WHERE $where";

    if ($conn->query($sql) === TRUE) {
        echo json_encode(
            array("mensagem" => "Equipa atualizada com sucesso."),
            JSON_UNESCAPED_UNICODE
        );
    } else {
        http_response_code(500);
        echo json_encode(
            array("erro" => $conn->error),
            JSON_UNESCAPED_UNICODE
        );
    }
}

/*
    ============================================================
    Outros métodos
    ============================================================
*/

else {
    http_response_code(405);
    echo json_encode(
        array("erro" => "Método não suportado. Use GET ou PUT."),
        JSON_UNESCAPED_UNICODE
    );
}

$conn->close();
?>