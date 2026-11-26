<?php
include("../config.inc.php");
include("../session.php");
validaSessao();

// O vendedor e identificado somente pela sessao autenticada.
$vendedor_id = filter_var(
    $_SESSION["CONTA_ID"],
    FILTER_VALIDATE_INT,
    ["options" => ["min_range" => 1]]
);
if ($vendedor_id === false) {
    header("Location: /sistema/vend/login.php");
    exit;
}

// O ID informado na URL identifica o produto, mas nao autoriza seu acesso.
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
if (!$id) {
    header("Location: /sistema/vend/prod/");
    exit;
}

$link = mysqli_connect("localhost", "root", "", "sistema");

// Apenas o proprietario pode carregar os dados para edicao.
$stmt = mysqli_prepare($link, "SELECT nome, preco, categoria_id FROM prod WHERE id = ? AND vendedor_id = ?");
mysqli_stmt_bind_param($stmt, "ii", $id, $vendedor_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$row) {
    header("Location: /sistema/vend/prod/");
    exit;
}

$nome = $row["nome"];
$preco = $row["preco"];
$categoria_id = $row["categoria_id"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = trim($_POST["nome"] ?? "");
    $preco = trim($_POST["preco"] ?? "");
    $categoria_input = $_POST["categoria_id"] ?? "";
    $categoria_id = null;

    if ($categoria_input !== "") {
        $categoria_id = filter_var($categoria_input, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
        if ($categoria_id === false) {
            $erro = "Categoria inválida";
        }
    }

    if (!$nome) {
        $erro = "Nome Vazio";
    } else if (!$preco) {
        $erro = "Preco Vazio";
    } else {
        if ($categoria_id !== null && $categoria_id !== false) {
            $stmt = mysqli_prepare($link, "SELECT categoria_id FROM categoria WHERE categoria_id = ?");
            mysqli_stmt_bind_param($stmt, "i", $categoria_id);
            mysqli_stmt_execute($stmt);
            if (!mysqli_stmt_get_result($stmt)->fetch_assoc()) {
                $erro = "Categoria inválida";
            }
            mysqli_stmt_close($stmt);
        }

        if (!isset($erro)) {
            // A propriedade e conferida novamente no proprio UPDATE.
            $stmt = mysqli_prepare($link,
                "UPDATE prod SET nome = ?, preco = ?, categoria_id = ? WHERE id = ? AND vendedor_id = ?"
            );
            mysqli_stmt_bind_param($stmt, "sdiii", $nome, $preco, $categoria_id, $id, $vendedor_id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            header("Location: /sistema/vend/prod/");
            exit;
        }
    }
}

$categorias = mysqli_query($link, "SELECT categoria_id, categoria FROM categoria ORDER BY categoria");

include("../../layout/header.php");
include("../menu.php");
?>

<br><br> Editar Produto <br><br>

<?php
if (isset($erro)) {
    echo "<span style=\"color:red; font-style: italic;\">";
    echo htmlspecialchars($erro, ENT_QUOTES, "UTF-8");
    echo "</span>";
}
?>

<form method="post">
    <table>
        <tr>
            <td>Nome:</td>
            <td><input type="text" name="nome" value="<?=htmlspecialchars($nome, ENT_QUOTES, "UTF-8");?>"></td>
        </tr>
        <tr>
            <td>Preço:</td>
            <td><input type="text" name="preco" value="<?=htmlspecialchars($preco, ENT_QUOTES, "UTF-8");?>"></td>
        </tr>
        <tr>
            <td>Categoria:</td>
            <td>
                <select name="categoria_id">
                    <option value="">Sem categoria</option>
                    <?php while ($categoria = mysqli_fetch_assoc($categorias)): ?>
                        <option value="<?=$categoria["categoria_id"];?>" <?=((string)($categoria_id ?? "") === (string)$categoria["categoria_id"]) ? "selected" : "";?>><?=htmlspecialchars($categoria["categoria"], ENT_QUOTES, "UTF-8");?></option>
                    <?php endwhile; ?>
                </select>
            </td>
        </tr>
        <tr>
            <td></td>
            <td><input type="submit" value="Editar"></td>
        </tr>
    </table>
</form>

<?php
include("../../layout/footer.php");
?>
