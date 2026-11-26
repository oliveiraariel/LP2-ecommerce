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
if ($vendedor_id === false || $vendedor_id === null) {
    header("Location: /sistema/vend/login.php");
    exit;
}

include("../../layout/header.php");
include("../menu.php");
?>

<br><br>PRODUTOS<br><br>

<a href="/sistema/vend/prod/add.php"><input type="button" value="+ Adicionar"></a>

<?php
    $link = mysqli_connect("localhost", "root", "", "sistema");
    $sql = "SELECT prod.nome, prod.preco, prod.id, categoria.categoria
            FROM prod
            LEFT JOIN categoria ON prod.categoria_id = categoria.categoria_id
            WHERE prod.vendedor_id = ?
            ORDER BY prod.nome";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "i", $vendedor_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    echo "<br><br>";
    echo "<table border='1px'>";
        echo "<tr>";
            echo "<th>";
                echo "Nome";
            echo "</th>";
            echo "<th>Categoria</th>";
            echo "<th>";
                echo "Preço";
            echo "<th>";
                echo "Editar";
            echo "</th>";
            echo "<th>";
                echo "Apagar";
            echo "</th>";
        echo "</tr>";
    while ($row = mysqli_fetch_assoc($result)){
        ?>
        <tr>
            <td>
                <?=htmlspecialchars($row["nome"], ENT_QUOTES, "UTF-8");?>
            </td>
            <td>
                <?=htmlspecialchars($row["categoria"] ?? "Sem categoria", ENT_QUOTES, "UTF-8");?>
            </td>
            <td>
                <?=htmlspecialchars($row["preco"], ENT_QUOTES, "UTF-8");?>
            </td>
            <td>
                <a href="/sistema/vend/prod/upd.php?id=<?= $row["id"];?>"
                style="color:black;"> Editar</a>
            </td>
            <td>
                <a href="/sistema/vend/prod/del.php?id=<?= $row["id"];?>"
                style="color:black;"> Apagar</a>
            </td>
            <?php
    }
    mysqli_stmt_close($stmt);
    mysqli_close($link);
    echo "</table>";
?>


<?php
include("../../layout/footer.php");
?>
