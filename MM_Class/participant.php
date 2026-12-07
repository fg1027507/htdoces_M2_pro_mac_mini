<?php
class Participant {
    public $name;

    function __construct($name)
    {
        $this->name = $name;
    }

    function Greet() {
        echo "Hello ". $this->name . "!";
    }
}
$name = new Participant("Jordan");
$name->Greet();
?>