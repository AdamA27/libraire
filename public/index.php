<?php
declare(strict_types=1);
use App\Core\Router;
use App\Core\Config;

require __DIR__ . '/../vendor/autoload.php';
Config::init();
$router = new Router();

$router->get('/', 'HomeController@index');

$router->get('/books', 'BooksController@index');
$router->get('/books/create', 'BooksController@create');
$router->post('/books', 'BooksController@store');
$router->get('/books/{id}', 'BooksController@show');
$router->get('/books/{id}/edit', 'BooksController@edit');
$router->post('/books/{id}/update', 'BooksController@update');
$router->post('/books/{id}/delete', 'BooksController@destroy');

$router->get('/authors', 'AuthorsController@index');
$router->get('/authors/create', 'AuthorsController@create');
$router->post('/authors', 'AuthorsController@store');
$router->get('/authors/{id}/edit', 'AuthorsController@edit');
$router->post('/authors/{id}/update', 'AuthorsController@update');
$router->post('/authors/{id}/delete', 'AuthorsController@destroy');

$router->get('/categories', 'CategoriesController@index');
$router->get('/categories/create', 'CategoriesController@create');
$router->post('/categories', 'CategoriesController@store');
$router->get('/categories/{id}/edit', 'CategoriesController@edit');
$router->post('/categories/{id}/update', 'CategoriesController@update');
$router->post('/categories/{id}/delete', 'CategoriesController@destroy');

$router->get('/customers', 'CustomersController@index');
$router->get('/customers/create', 'CustomersController@create');
$router->post('/customers', 'CustomersController@store');
$router->get('/customers/{id}/edit', 'CustomersController@edit');
$router->post('/customers/{id}/update', 'CustomersController@update');
$router->post('/customers/{id}/delete', 'CustomersController@destroy');

$router->get('/orders', 'OrdersController@index');
$router->get('/orders/create', 'OrdersController@create');
$router->post('/orders', 'OrdersController@store');
$router->get('/orders/{id}', 'OrdersController@show');

$router->dispatch();
