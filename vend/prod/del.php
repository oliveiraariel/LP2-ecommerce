<?php
include("../config.inc.php");
include("../session.php");
validaSessao();

// O vendedor e identificado exclusivamente pela sessao autenticada.
$vendedor_id = filter_var(
    $_SESSION["CONTA_ID"],
    FILTER_VALIDATE_INT,
    ["options" => ["min_range" => 1]]
);
if ($vendedor_id === false) {
    header("Location: /sistema/vend/login.php");
    exit;
}

// O ID da URL identifica o produto, mas nao concede permissao para exclui-lo.
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
if (!$id) {
    header("Location: /sistema/vend/prod/");
    exit;
}

$link = mysqli_connect("localhost", "root", "", "sistema");

// A confirmacao so pode mostrar produtos do proprio vendedor.
$stmt = mysqli_prepare($link, "SELECT id, nome FROM prod WHERE id = ? AND vendedor_id = ?");
mysqli_stmt_bind_param($stmt, "ii", $id, $vendedor_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$row) {
    header("Location: /sistema/vend/prod/");
    exit;
}

// A exclusao so ocorre mediante confirmacao enviada por POST.
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $token = $_POST["csrf_token"] ?? null;
    if (!is_string($token) ||
        !isset($_SESSION["CSRF_DELETE_PROD"]) ||
        !hash_equals($_SESSION["CSRF_DELETE_PROD"], $token)) {
        http_response_code(403);
        exit("Requisicao nao autorizada.");
    }

    // Mesmo apos a confirmacao, o DELETE confere a propriedade no banco.
    $stmt = mysqli_prepare($link, "DELETE FROM prod WHERE id = ? AND vendedor_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $id, $vendedor_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header("Location: /sistema/vend/prod/");
    exit;
}

// Token para impedir confirmacoes de exclusao enviadas por outros sites.
if (empty($_SESSION["CSRF_DELETE_PROD"])) {
    $_SESSION["CSRF_DELETE_PROD"] = bin2hex(random_bytes(32));
}

include("../../layout/header.php");
include("../menu.php");
?>

<br><br>Apagar produto<br><br>

Tem certeza que deseja apagar o produto "<?=htmlspecialchars($row["nome"], ENT_QUOTES, "UTF-8");?>"?

<a href="/sistema/vend/prod/"><input type="button" value="Não"></a>
<form method="post" action="/sistema/vend/prod/del.php?id=<?=$id;?>" style="display:inline;">
    <input type="hidden" name="csrf_token" value="<?=htmlspecialchars($_SESSION["CSRF_DELETE_PROD"], ENT_QUOTES, "UTF-8");?>">
    <input type="submit" value="Sim">
</form>

<?php
include("../../layout/footer.php");
?>
