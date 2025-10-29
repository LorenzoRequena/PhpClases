<?php

    include_once("controller/validar_controllers.php");
    
    $v = new ValidarUsuario();    
    echo  $v->login("mp","1234");
   
   



