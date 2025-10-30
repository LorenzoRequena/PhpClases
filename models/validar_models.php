<?php

    class validar_models {
        private $login="lr"; 
        private $password="1234";

        public function validar_user($l,$p){

            if($l==$this->login && $p==$this->password){
                return true;
                

            }else{

                return false;
                
            }
        }
    }

