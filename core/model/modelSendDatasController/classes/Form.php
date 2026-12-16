<?php

declare(strict_types=1);

namespace Core\model\modelSendDatasController\classes;

class Form
{
    private $data;

    public function __construct($data = array())
    {
        $this->data = $data;
    }

    public function input($name)
    {
        return '<input type="text" name="' . $name . '">';
    }

    public function submit()
    {
        return '<button type="submit">Envoyer</button>';
    }
}