<?php

namespace App\Models;

use CodeIgniter\Model;

class CustomerModel extends Model
{
    protected $table      = 'customers';
    protected $primaryKey = 'id';

   protected $allowedFields = [
    'name',
    'phone',
    'email',
    'address',
    'tin_number',
    'vrn',
    'created_at'
];

    protected $useTimestamps = false;
}