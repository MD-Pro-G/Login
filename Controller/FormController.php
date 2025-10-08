<?php
    namespace Controller\FormController;

use Controller\FormTriggers\FormTriggers;
use Model\FormUser\FormUser;
use Services\Validate\Validate;

    require_once './FormTriggers.php';

    Class FormController{
        private $username, $password ; 
        public function index(){
            if($_SERVER['REQUEST_METHOD'] === 'POST'){
                $this->username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
                $this->password = filter_input(INPUT_POST, 'password', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

                if(empty($this->username) || empty($this->password)){
                    FormTriggers::errorTrigger("Please Fill all the requied fields");
                }else{
                    $formUser = new FormUser();
                    $formUser->usename = $this->username; 
                    $formUser->pass = $this->password ; 

                    $result = Validate::validate($formUser);

                    if(!empty($result)){
                        foreach($result as $res){
                            FormTriggers::errorTrigger($res);
                        }
                    }else{
                        FormTriggers::messageTrigger("Success");
                    }

                }
            }else{
                header('Location: ../index.html'); 
            }
        }
    }

   
?>
<!-- <a href="../index.html"></a> -->
