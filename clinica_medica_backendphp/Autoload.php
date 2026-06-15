<?php
spl_autoload_register(function (string $classe) {
    
    $prefixo = 'App\\';
    
    $diretorioBase = __DIR__ . DIRECTORY_SEPARATOR;
    
    $tamanhoPrefixo = strlen($prefixo);
    if (strncmp($prefixo, $classe, $tamanhoPrefixo) !== 0) {
        return;
    }
    
    $classeRelativa = substr($classe, $tamanhoPrefixo);
    
    $ficheiro = $diretorioBase . str_replace('\\', DIRECTORY_SEPARATOR, $classeRelativa) . '.php';
    
    if (file_exists($ficheiro)) {
        require_once $ficheiro;
    }
});