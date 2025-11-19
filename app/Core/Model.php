<?php
namespace App\Core;
abstract class Model {
  protected string $table;
  protected string $primaryKey='id';
  public function all(): array {
    $st=Database::pdo()->query("SELECT * FROM {$this->table} ORDER BY {$this->primaryKey} DESC");
    return $st->fetchAll();
  }
  public function find(int $id): ?array {
    $st=Database::pdo()->prepare("SELECT * FROM {$this->table} WHERE {$this->primaryKey}=:id");
    $st->execute(['id'=>$id]); $r=$st->fetch(); return $r?:null;
  }
  public function insert(array $data): int {
    $cols=array_keys($data);
    $fields='`'.implode('`,`',$cols).'`';
    $place=':'.implode(',:',$cols);
    $sql="INSERT INTO {$this->table} ($fields) VALUES ($place)";
    Database::pdo()->prepare($sql)->execute($data);
    return (int)Database::pdo()->lastInsertId();
  }
  public function update(int $id,array $data): bool {
    $sets=implode(',',array_map(fn($c)=>"`$c`=:$c",array_keys($data)));
    $sql="UPDATE {$this->table} SET $sets WHERE {$this->primaryKey}=:id";
    return Database::pdo()->prepare($sql)->execute($data+['id'=>$id]);
  }
  public function delete(int $id): bool {
    $st=Database::pdo()->prepare("DELETE FROM {$this->table} WHERE {$this->primaryKey}=:id");
    return $st->execute(['id'=>$id]);
  }
}
