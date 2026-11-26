<?php

function contaValida($username, $password) {
    // O ID e guardado apenas durante esta requisicao, ate registraConta().
    unset($GLOBALS["contaValidada"]);

    $link = mysqli_connect("localhost", "root", "", "sistema");
    $sql = "SELECT id FROM account WHERE username = ? AND password = PASSWORD(?) LIMIT 1";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $username, $password);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $id);

    $encontrou = mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($link);

    if ($encontrou) {
        $GLOBALS["contaValidada"] = [
            "id" => (int) $id,
            "username" => $username
        ];
        return true;
    }

    return false;
}

function registraConta($username) {
    // Nao consulta novamente por username: usa o ID ja autenticado.
    if (!isset($GLOBALS["contaValidada"]) ||
        $GLOBALS["contaValidada"]["username"] !== $username) {
        return false;
    }

    if (session_status() !== PHP_SESSION_ACTIVE && !session_start()) {
        return false;
    }

    if (!session_regenerate_id(true)) {
        return false;
    }

    $_SESSION = [];
    $_SESSION["CONTA_ID"] = $GLOBALS["contaValidada"]["id"];
    unset($GLOBALS["contaValidada"]);
    return true;
}

function logout() {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    session_unset();
    session_destroy();
    header("Location: ./login.php");
    exit;
}

function validaSessao() {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    if (empty($_SESSION["CONTA_ID"])) {
        header("Location: ./login.php");
        exit;
    }
}
