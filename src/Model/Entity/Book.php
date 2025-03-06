<?php //src/Model/Entity/Book.php

namespace App\Model\Entity;

use Cake\ORM\Entity;

class Book extends Entity {
    protected array $_accessible = [
        'id' => false,
        '*' =>true
    ];

    //img
    public function _getCoverpath() {
        if(empty($this->cover))
            return 'defaultcover.webp';
        else
            return 'covers/'.$this->cover;
    }
}