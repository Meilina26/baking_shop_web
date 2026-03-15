<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table = 'orders';          
    protected $primaryKey = 'id';         
    
    protected $allowedFields = [
    'user_id',
    'total',
    'status',
    'tanggal',
    'metode_pembayaran',
    'bukti_pembayaran',
    'provinsi'
];

public function getData($id = false){
    if($id == false){
        return $this->findAll();
    } 
    return $this->where(['id' => $id])-> first();
}

}
