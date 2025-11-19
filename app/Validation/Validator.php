<?php
namespace App\Validation;
final class Validator {
  public static function make(array $data, array $rules): array {
    $errors=[];
    foreach($rules as $f=>$rstr){
      $v=$data[$f]??null; $rulesArr=explode('|',$rstr);
      foreach($rulesArr as $r){
        if($r==='required' && ($v===null || $v==='')) $errors[$f][]='requis';
        elseif($r==='int' && filter_var($v,FILTER_VALIDATE_INT)===false) $errors[$f][]='entier';
        elseif($r==='numeric' && !is_numeric($v)) $errors[$f][]='numérique';
        elseif(str_starts_with($r,'min:')){
          $min=(float)substr($r,4);
          if(is_numeric($v) && $v<$min) $errors[$f][]='min '+$min;
          if(is_string($v) && mb_strlen($v)<$min) $errors[$f][]='min '+$min+' caractères';
        }
      }
    }
    return $errors;
  }
}
