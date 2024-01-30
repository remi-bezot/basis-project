<?php

declare(strict_types=1);

namespace Core\publics\src\model\classes;

use Core\publics\src\model\interfaces\FormatingMetaDatasInterface;

class FormatingMetaDatas implements FormatingMetaDatasInterface
{

    public function FormatingMetaTitle($metaTitle)
    {
        echo'<title>' . $metaTitle . '</title>';
    }

    public function FormatingMetaDescription($metaDescription)
    {
        echo'<meta name="description" content="' . $metaDescription . '"/>';
    }
}