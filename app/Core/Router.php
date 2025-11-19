<?php
namespace App\Core;
class Router {
  private array $routes=['GET'=>[],'POST'=>[]];
  public function get(string $p,string $a):void{$this->routes['GET'][$p]=$a;}
  public function post(string $p,string $a):void{$this->routes['POST'][$p]=$a;}

  public function dispatch(): null {
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

    // 1) Si PATH_INFO est dispo (ex: index.php/books), on le prend
    if (!empty($_SERVER['PATH_INFO'])) {
      $path = '/' . ltrim($_SERVER['PATH_INFO'], '/');
    } else {
      // 2) Sinon, on retire le sous-dossier (ex: /librairie_mvc/public) de REQUEST_URI
      $uri = strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
      $scriptDir = rtrim(str_replace('\\','/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
      $path = '/' . ltrim(preg_replace('#^' . preg_quote($scriptDir, '#') . '#', '', $uri), '/');
    }
    if ($path !== '/') { $path = rtrim($path, '/'); }

    foreach ($this->routes[$method] as $pattern => $action)  {
      $regex = '#^' . preg_replace('#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#', '(?P<$1>[^/]+)', $pattern) . '$#';
      if (preg_match($regex, $path, $m)) {
        [$controller, $methodName] = explode('@', $action);
        $fqcn = 'App\\Controllers\\' . $controller;
        $ctrl = new $fqcn();
        return $ctrl->$methodName(...array_values(array_filter($m, 'is_string', ARRAY_FILTER_USE_KEY)));
      }
    }
    http_response_code(404);
    echo '404 Not Found';
  }
}
