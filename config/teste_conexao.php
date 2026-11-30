<?php  
    /*
    
    */

    require 'conexao.php';

    $smtp = $pdo->query('SELECT count(*) as total FROM campanhas');
    $resultado = $smtp->fetch();
    echo '<h2>Total de campanhas:<strong> ' . $resultado['total'] . '</strong></h2>';
    
?>