<?php
namespace App\Controllers;
use App\Core\Controller;
use App\Models\Author;
use App\Validation\Validator;
class AuthorsController extends Controller{
  private Author $Author;
  public function __construct(){ parent::__construct(); $this->Author=new Author(); }
  public function index(): void { $authors=$this->Author->all(); $this->render('authors/index.twig', compact('authors')); }
  public function create(): void { $this->render('authors/create.twig'); }
  public function store(): void {
    $data=['name'=>trim($_POST['name']??''),'bio'=>trim($_POST['bio']??'')];
    $errors=Validator::make($data,['name'=>'required|min:2']);
    if($errors){ $this->render('authors/create.twig',['errors'=>$errors,'old'=>$data]); return; }
    $this->Author->insert($data); $this->redirect($this->url('/authors'));
  }
  public function edit(int $id): void { $author=$this->Author->find($id); $this->render('authors/edit.twig', compact('author')); }
  public function update(int $id): void { $data=['name'=>trim($_POST['name']??''),'bio'=>trim($_POST['bio']??'')]; $this->Author->update($id,$data); $this->redirect($this->url('/authors')); }
  public function destroy(int $id): void { $this->Author->delete($id); $this->redirect($this->url('/authors')); }
  private function url(string $path): string { $base=rtrim(str_replace('\\','/', dirname($_SERVER['SCRIPT_NAME'] ?? '')),'/'); return $base.$path; }
}
