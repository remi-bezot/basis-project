<?php 

namespace Core\libs\homeFramework\container;

//use Core\libs\homeFramework\container\InvoiceController;
//use Core\libs\homeFramework\container\OrderController;
//use PhpParser\Node\Stmt\Static_;
use Core\libs\homeFramework\container\Router;

class App
{
    public static Container $container;
    
    public function __construct(protected Router $route ){

    /* 
    !manually injecting container
        Static::$container =new Container ;
        Static::$container->set(InvoiceController::class, function(Container $container){
            return new InvoiceController($container->get(OrderController::class));
        }) ;
        Static::$container->set(OrderController::class, fn() => new OrderController());
    !End manually injecting container
    */ 

    }

    public function run(){
        echo $this->route->resolve($_SERVER['REQUEST_URI']) ;
    }
}