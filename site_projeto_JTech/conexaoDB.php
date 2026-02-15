<?php
    function conectar() {
        $servidor = "mysql831.umbler.com";
        $usuario = "joao";
        $senha = "joaojunio2009";
        $bd = "usuariosjtech";

        $con = new mysqli($servidor, $usuario, $senha, $bd);
        return $con;
    }

    $conexao = conectar();

?>