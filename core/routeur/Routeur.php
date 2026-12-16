<?php

namespace Core\routeur;

class Routeur
{
    private $UrlFormateInterface;

    public function __construct(
            \Core\model\modelSendDatasController\interfaces\UrlFormateInterfaces $UrlFormateInterface
    )
    {
        $this->UrlFormateInterface = $UrlFormateInterface;
    }

    public function hydrate(array $donnees, $class)
    {
        foreach ($donnees as $key => $value) {
            // On récupère le nom du setter correspondant à l'attribut
            $method = 'set' . ucfirst($key);
            // Si le setter correspondant existe.
            if (method_exists($class, $method)) {
                // On appelle le setter
                $class->$method($value);
            }
        }
    }

    public function routeur()
    {
        $array = $this->UrlFormateInterface->groupPages();
        $setters = $this->UrlFormateInterface->settersMerge();
        foreach ($array as $value) {
            if (!empty($value["controllerCompletePathFormate"])) {
                if (class_exists($value["controllerCompletePathFormate"])) {
                    $dic = new \Core\dic\classes\DIC();
                    $class = $dic->resolveDependance($value["controllerCompletePathFormate"]);
                    $reflectedClass = new \ReflectionClass($value["controllerCompletePathFormate"]);
                    $method = $value["method"];
                    if ($reflectedClass->hasMethod($method)) {
                        if (!empty($setters["settersValues"]) OR !empty($value['values'])) {
                            $slug = array_merge($setters["settersValues"],$value['values']);
                            $this->hydrate($slug, $class);
                        } else {
                            $slug = "";
                        }
                        echo $class->$method();
                    }
                }
            }
        }
    }
}