<?php //src/Model/Table/AuthorsTable.php

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

class AuthorsTable extends Table {
    public function initialize(array $c): void
    {
        parent::initialize($c);

        //ajoute le comportement pour qu'il s'occupe tout seul de created et modified
        $this->addBehavior('Timestamp');

        $this->hasMany('Books',[
            'foreignKey' => 'author_id',
        ]);

    }

    public function validationDefault(Validator $v): Validator {
        
        $v->notEmptyString('name')
        ->maxLength('name', 100)
        ->minLength('name', 3);

        return $v;
    }
}