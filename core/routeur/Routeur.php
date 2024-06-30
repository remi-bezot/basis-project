<?php

namespace Core\routeur;

class Routeur
{
    private static $queryParams;
    private static $explodePath;
    private $path;
    private $RouteurPrepareInterface;
    private $UrlFormateInterface;

    public function __construct(
            \Core\model\modelSendDatasController\interfaces\RouteurPrepareInterface $RouteurPrepareInterface,
            \Core\model\modelSendDatasController\interfaces\UrlFormateInterfaces $UrlFormateInterface
            )
    {
        $this->RouteurPrepareInterface = $RouteurPrepareInterface;
        $this->UrlFormateInterface = $UrlFormateInterface;
    }

    public function manageParams()
    {
        //return $this->RouteurPrepareInterface->manageParams();
    }

    public function resolveDependances()
    {
        $interfaces = $this->RouteurPrepareInterface->routeurPath();

        $dic = new \Core\dic\classes\DIC();

        return $dic->resolveDependance($interfaces);
    }

    /*
      public function method()
      {
      return $this->RouteurPrepareInterface->method();
      }
     */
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
        $arrayTest = $this->UrlFormateInterface->path();
var_dump($arrayTest);
        $array = $this->RouteurPrepareInterface->path();

        if (!empty($array["controller"])) {
            foreach ($array["controller"] as $key => $value) {
                if (class_exists($value)) {
                    $dic = new \Core\dic\classes\DIC();
                    $class = $dic->resolveDependance($value);
                    $reflectedClass = new \ReflectionClass($value);
                    $method = $array["method"][$key];
                    if ($reflectedClass->hasMethod($method)) {
                        if (!empty($array["slug"])) {
                            $slug = $array["slug"];

                            $this->hydrate($slug, $class);
                        } else {
                            $slug = "";
                        }

                        echo $class->$method();
                    }
                }
                //echo $array["method"][$key];
            }
        }
        /*
          $nameSpaceClasses = $this->RouteurPrepareInterface->controller();

          if ($nameSpaceClasses !== null) {
          foreach ($nameSpaceClasses as $datas) {
          if (class_exists($datas)) {
          $dic = new \Core\dic\classes\DIC();
          $class = $dic->resolveDependance($datas);
          $reflectedClass = new \ReflectionClass($datas);
          $method = $this->RouteurPrepareInterface->method();

          if ($reflectedClass->hasMethod($method)) {
          $slug = $this->RouteurPrepareInterface->slugName();
          if ($reflectedClass->hasMethod("setValues")) {
          $class->setValues($slug);
          }
          echo $class->$method();
          }
          }
          }
          } else {
          echo "Erreur 404";
          }
         */
    }
}