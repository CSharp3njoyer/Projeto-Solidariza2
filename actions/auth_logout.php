<?php

    session_start();

    $_SESSION = [];

    //limpa os cookies da pagina
    if(ini_get('session.use_cookies')){
        $params = session_get_cookie_params();
        setcookie(
            session_name(), '', time() - 42000,
            $parasm["path"],
            $parasm["domain"],
            $parasm["secure"],
            $parasm["httponly"]
        );
    }
    // destroi a sessão do usuario e leva pra pagina de login
    session_destroy();
    header('location: ../login.php?sucesso=logout');
    exit;
?>