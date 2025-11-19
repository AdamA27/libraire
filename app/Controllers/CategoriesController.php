<?php
namespace App\Controllers;
use App\Core\Controller;
use App\Models\Category;
use App\Validation\Validator;
class CategoriesController extends Controller{
  private Category $Category;
  public function __construct(){ parent::__construct(); $this->Category=new Category(); }
  public function index(): void { $categories=$this->Category->all(); $this->render('categories/index.twig', compact('categories')); }
  public function create(): void { $this->render('categories/create.twig'); }
  public function store(): void {
    $data=['label'=>trim($_POST['label']??'')];
    $errors=Validator::make($data,['label'=>'required|min:2']);
    if($errors){ $this->render('categories/create.twig',['errors'=>$errors,'old'=>$data]); return; }
    $this->Category->insert($data); $this->redirect($this->url('/categories'));
  }
  public function edit(int $id): void { $category=$this->Category->find($id); $this->render('categories/edit.twig', compact('category')); }
  public function update(int $id): void { $data=['label'=>trim($_POST['label']??'')]; $this->Category->update($id,$data); $this->redirect($this->url('/categories')); }
  public function destroy(int $id): void { $this->Category->delete($id); $this->redirect($this->url('/categories')); }
  private function url(string $path): string { $base=rtrim(str_replace('\\','/', dirname($_SERVER['SCRIPT_NAME'] ?? '')),'/'); return $base.$path; }
}
