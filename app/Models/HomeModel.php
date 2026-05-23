<?php

namespace App\Models;

use CodeIgniter\Model;

class HomeModel extends Model
{
    protected $table = 'user';

    protected $primaryKey = 'id';

    protected $allowedFields = [
        'referral_id','fullname','password','mobile','gmail','hash_password',
        ];
    
    
   public function user_register($userDetails)
    {
       
        return $this->insert($userDetails);
    }

   
}