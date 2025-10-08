<?php

    namespace Attributes; 
    use Attribute;

    #[\Attribute]
    Class Name{
        public function __construct(
            public string $pattern = '/^([A-Za-z ]{1,}\s?)+$/'
        ){

        }
    }

    #[\Attribute]
    Class Password{
        public function __construct(
            public string $pattern = '/[[:alnum:][:punct:]]{6}/'
        ){
            
        }
    }
?>