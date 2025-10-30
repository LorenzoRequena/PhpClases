<?php

    include_once("controller/validar_controllers.php");
    
    $v = new ValidarUsuario();    
    echo  $v->login("lr","1234");
   
   



