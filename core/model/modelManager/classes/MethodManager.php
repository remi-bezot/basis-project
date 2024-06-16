<?php

namespace Core\model\modelManager\classes;

class MethodManager implements \Core\model\modelManager\interfaces\MethodManagerInterfaces
{
    private $db;
    private static $methodManagerPrepare;

    public function __construct(
            \Core\model\modelManager\interfaces\DataBaseRequestsInterface $db
    )
    {
        $this->db = $db;
    }

    private function methodManagerPrepare()
    {
        if (empty(self::$methodManagerPrepare)) {
            self::$methodManagerPrepare = $this->db->prepare('SELECT *
                FROM method_default_translation
                LEFT JOIN method_default ON method_default_id = method_default_translation_method
                LEFT JOIN pays_langues ON pays_langues_id = method_default_translation_country_language
            WHERE method_default_translation_url = :method_default_translation_url AND pays_langues_abrege = :pays_langues_abrege
            ');
        }
        return self::$methodManagerPrepare;
    }

    public function methodManager($url, $countryLanguage)
    {
        $attributes = ['method_default_translation_url' => $url,
            'pays_langues_abrege' => $countryLanguage
        ];
        $methodManager = $this->db->execute($this->methodManagerPrepare(), $attributes);
        return $methodManager;
    }
}