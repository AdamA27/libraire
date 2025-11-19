<?php
namespace App\Controllers;
use App\Core\Controller;
use App\Core\Database;
use App\Models\Order;
use App\Models\OrderItem;
use App\Validation\Validator;
class OrdersController extends Controller{
  private Order $Order; private OrderItem $OrderItem;
  public function __construct(){ parent::__construct(); $this->Order=new Order(); $this->OrderItem=new OrderItem(); }
  public function index(): void {
    $sql="SELECT o.id, o.order_date, o.total, c.fullname FROM orders o JOIN customers c ON c.id=o.customer_id ORDER BY o.id DESC";
    $orders=Database::pdo()->query($sql)->fetchAll();
    $this->render('orders/index.twig', compact('orders'));
  }
  public function create(): void { $this->render('orders/create.twig'); }
  public function store(): void {
    $custId=(int)($_POST['customer_id']??0);
    if($custId<=0 || !Database::exists('customers',$custId)){ $this->render('orders/create.twig', ['errors'=>['customer_id'=>['client invalide']]]); return; }
    $pdo=Database::pdo(); $pdo->beginTransaction();
    try{
      $orderId=$this->Order->insert(['customer_id'=>$custId,'order_date'=>($_POST['order_date']??date('Y-m-d')),'total'=>0]);
      $items=$_POST['items']??[]; $grand=0;
      foreach($items as $it){
        $bid=(int)($it['book_id']??0);
        if($bid<=0 || !Database::exists('books',$bid)) { continue; }
        $row=['order_id'=>$orderId,'book_id'=>$bid,'quantity'=>(int)($it['quantity']??0),'unit_price'=>(float)($it['unit_price']??0)];
        if($row['quantity']<=0) continue;
        $this->OrderItem->insert($row);
        $grand += $row['quantity']*$row['unit_price'];
      }
      $this->Order->update($orderId,['total'=>$grand]);
      $pdo->commit(); $this->redirect($this->url('/orders/'.$orderId));
    }catch(\Throwable $e){ $pdo->rollBack(); if(APP_DEBUG) throw $e; $this->render('orders/create.twig',['errors'=>['global'=>['Erreur enregistrement']]]); }
  }
  public function show(int $id): void {
    $o=Database::pdo()->prepare("SELECT o.*, c.fullname FROM orders o JOIN customers c ON c.id=o.customer_id WHERE o.id=:id");
    $o->execute(['id'=>$id]); $order=$o->fetch();
    $i=Database::pdo()->prepare("SELECT oi.*, b.title FROM order_items oi JOIN books b ON b.id=oi.book_id WHERE oi.order_id=:id");
    $i->execute(['id'=>$id]); $items=$i->fetchAll();
    $this->render('orders/show.twig', compact('order','items'));
  }
  private function url(string $path): string { $base=rtrim(str_replace('\\','/', dirname($_SERVER['SCRIPT_NAME'] ?? '')),'/'); return $base.$path; }
}
