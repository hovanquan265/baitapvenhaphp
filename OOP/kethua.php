<?php

class person {
    protected $name;
    protected $age;

    public function __construct($name, $age) {
        $this->name = $name;
        $this->age = $age;
    }

    public function showinfo() {
        echo "Name:  $this->name <br>";
        echo "Age: $this->age <br>";
    }   
}

class student extends person {
    private $id;

    public function __construct($id, $name, $age) {
        parent::__construct($name, $age);
        $this->id = $id;
    }

    public function showinfo():void {
        parent::showinfo();
        echo "ID: $this->id <br>";  
    }
}

$student = new student("S001", "Vựt", 20);
$student->showinfo();

?>