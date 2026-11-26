<?php
include("./config.inc.php");
include("./session.php");

$username = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST["username"] ?? "";
    $password = $_POST["password"] ?? "";

    if (is_string($username) && is_string($password) && contaValida($username, $password)) {
        if (registraConta($username)) {
            header("Location: ./index.php");
            exit;
        }
        $mensagem = "Não foi possível iniciar a sessão. Tente novamente.";
    } else {
        $mensagem = "Username ou Password incorreto!";
    }

    if (!is_string($username)) {
        $username = "";
    }
}

include("../layout/header.php");
?>

<form name="formLogin" method="POST">
    <table>
        <tr>
            <td colspan="2">
                <?=isset($mensagem) ? htmlspecialchars($mensagem, ENT_QUOTES, "UTF-8") : "";?>
            </td>
        </tr>
        <tr>
            <td>Username:</td>
            <td>
                <input type="text" name="username"
                    value="<?=htmlspecialchars($username, ENT_QUOTES, "UTF-8");?>">
            </td>
        </tr>
        <tr>
            <td>Password:</td>
            <td>
                <input type="password" name="password">
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <input type="submit" name="submit" value="Submit">
            </td>
        </tr>
    </table>
</form>
<script language="JavaScript" type="text/javascript">
    <!--
    if (document.formLogin.username.value) {
        document.formLogin.password.focus();
    } else {
        document.formLogin.username.focus();
    }
    //-->
</script>

SEJA BEM VINDO!

<?php
include("../layout/footer.php");
?>
