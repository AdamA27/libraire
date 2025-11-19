<?php
namespace App\Core;
use Twig\Environment; use Twig\Loader\FilesystemLoader;
abstract class Controller {
  protected Environment $view;
  public function __construct(){
    $loader=new FilesystemLoader(__DIR__.'/../../views');
    $this->view=new Environment($loader,['cache'=>false]);
    $base=rtrim(str_replace('\\','/', dirname($_SERVER['SCRIPT_NAME'] ?? '')),'/');
    $this->view->addGlobal('base',$base);
  }
  protected function render(string $tpl,array $data=[]): void { echo $this->view->render($tpl,$data); }
  protected function redirect(string $to): void { header('Location: '.$to); exit; }
}
