<?php
    namespace Model\FormUser;

    use Attributes\Name; 
    use Attributes\Password; 

    Class FormUser{

        #[Name]
        public string $usename ; 

        #[Password]
        public string $pass; 
    }
?>