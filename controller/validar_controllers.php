<?php

include_once("models/validar_models.php");

    class ValidarUsuario{

        public function login($user,$pass){
            
            $conex = new validar_models();

            if($user == "" && $pass == ""){

                return "se deben llenar todos los campos";

            }else if($conex->validar_user($user,$pass)) {
                return "Bienvenido";
             }
            else{
                return "Credenciales invalidas intente de nuevo";
            }
           
        }
    }