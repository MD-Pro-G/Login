<?php
    namespace Services\Validate;

use Attributes\Name;
use Attributes\Password;
use ReflectionClass;

    Class Validate{
        public function validate(Object $obj){
            $result = []; 

            $reflection = new ReflectionClass($obj); 
            $properties = $reflection->getProperties();

            foreach($properties as $property){
                $value = $property->getValue($obj);

                $attributes = $property->getAttributes();

                foreach($attributes as $attr){
                    $instances = $attr->newInstance();

                    if($instances instanceof Name){
                        if(!preg_match($instances->pattern, $value)){
                            $result[] = "Invalid UserName";
                        }
                    }

                    if($instances instanceof Password){
                        if(!preg_match($instances->pattern, $value)){
                            $result[] = "Password must be 6 Characters";
                        }

                    }
                }

            }

            return $result; 
        }
    }
?>