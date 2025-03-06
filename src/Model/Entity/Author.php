<?php //src/Model/Entity/Authors.php

namespace App\Model\Entity;

use Cake\ORM\Entity;

class Author extends Entity {
    protected array $_accessible = [
        'id' => false,
        '*' =>true
    ];
}