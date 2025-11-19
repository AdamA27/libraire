<?php
namespace App\Controllers;
use App\Core\Controller;
use App\Core\Database;
use App\Models\Book;
use App\Models\Author;
use App\Validation\Validator;
class BooksController extends Controller{
  private Book $Book; private Author $Author;
  public function __construct(){ parent::__construct(); $this->Book=new Book(); $this->Author=new Author(); }
  public function index(): void { $books=$this->Book->all(); $this->render('books/index.twig', compact('books')); }
  public function show(int $id): void { $book=$this->Book->find($id); $this->render('books/show.twig', compact('book')); }
  public function create(): void { $authors=$this->Author->all(); $this->render('books/create.twig', compact('authors')); }
  public function store(): void {
    $data=['title'=>trim($_POST['title']??''),'author_id'=>(int)($_POST['author_id']??0),'price'=>(float)($_POST['price']??0),'stock'=>(int)($_POST['stock']??0),'isbn'=>trim($_POST['isbn']??'')];
    $errors=Validator::make($data,['title'=>'required|min:2','author_id'=>'required|int|min:1','price'=>'required|numeric|min:0','stock'=>'required|int|min:0']);
    if($data['author_id']>0 && !Database::exists('authors',$data['author_id'])){ $errors['author_id'][]='auteur inexistant'; }
    if($errors){ $authors=$this->Author->all(); $this->render('books/create.twig',['errors'=>$errors,'old'=>$data,'authors'=>$authors]); return; }
    $id=$this->Book->insert($data); $this->redirect($this->url('/books/'.$id));
  }
  public function edit(int $id): void { $book=$this->Book->find($id); $authors=$this->Author->all(); $this->render('books/edit.twig', compact('book','authors')); }
  public function update(int $id): void {
    $data=['title'=>trim($_POST['title']??''),'author_id'=>(int)($_POST['author_id']??0),'price'=>(float)($_POST['price']??0),'stock'=>(int)($_POST['stock']??0),'isbn'=>trim($_POST['isbn']??'')];
    if($data['author_id']<=0 || !Database::exists('authors',$data['author_id'])){ $authors=$this->Author->all(); $this->render('books/edit.twig',['book'=>$this->Book->find($id),'authors'=>$authors,'errors'=>['author_id'=>['auteur invalide']]]); return; }
    $this->Book->update($id,$data); $this->redirect($this->url('/books/'.$id));
  }
  public function destroy(int $id): void { $this->Book->delete($id); $this->redirect($this->url('/books')); }
  private function url(string $path): string { $base=rtrim(str_replace('\\','/', dirname($_SERVER['SCRIPT_NAME'] ?? '')),'/'); return $base.$path; }
}
