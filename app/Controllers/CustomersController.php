<?php
namespace App\Controllers;
use App\Core\Controller;
use App\Models\Customer;
use App\Validation\Validator;
class CustomersController extends Controller{
  private Customer $Customer;
  public function __construct(){ parent::__construct(); $this->Customer=new Customer(); }
  public function index(): void { $customers=$this->Customer->all(); $this->render('customers/index.twig', compact('customers')); }
  public function create(): void { $this->render('customers/create.twig'); }
  public function store(): void {
    $data=['fullname'=>trim($_POST['fullname']??''),'email'=>trim($_POST['email']??'')];
    $errors=Validator::make($data,['fullname'=>'required|min:2','email'=>'required']);
    if($errors){ $this->render('customers/create.twig',['errors'=>$errors,'old'=>$data]); return; }
    $this->Customer->insert($data); $this->redirect($this->url('/customers'));
  }
  public function edit(int $id): void { $customer=$this->Customer->find($id); $this->render('customers/edit.twig', compact('customer')); }
  public function update(int $id): void { $data=['fullname'=>trim($_POST['fullname']??''),'email'=>trim($_POST['email']??'')]; $this->Customer->update($id,$data); $this->redirect($this->url('/customers')); }
  public function destroy(int $id): void { $this->Customer->delete($id); $this->redirect($this->url('/customers')); }
  private function url(string $path): string { $base=rtrim(str_replace('\\','/', dirname($_SERVER['SCRIPT_NAME'] ?? '')),'/'); return $base.$path; }
}
