<?php
    namespace Controller\FormTriggers; 
    session_start();

    Class FormTriggers{
        public static function errorTrigger($error){
            $_SESSION['result'] = $error; 
            header('Location: ../index.html');
        }

        public static function messageTrigger($message){
            $_SESSION['result'] = $message; 
            header('Location: ../index.html');
        }
    }
?>