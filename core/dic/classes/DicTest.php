<?php

namespace Core\dic\classes;

class DicTest
{
    private $sitePart;
    private $test;

    public function setTest($sitePart)
    {
        $this->sitePart = $sitePart . ',3';
    }
    
    public function setTest1($test)
    {
        $this->test = $test;
    }
    
    public function tt()
    {
        echo $this->sitePart;
        echo $this->test;
    }
}