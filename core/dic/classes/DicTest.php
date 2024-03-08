<?php

namespace Core\dic\classes;

class DicTest
{
    private function reflection($reflexion)
    {
        return new \ReflectionClass($reflexion);
    }
    public function test()
    {
        $test = $this->reflection(new \Core\controller\classes\MenuController);
        return $test->getFileName();
    }
}