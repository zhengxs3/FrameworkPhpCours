<?php //src/Model/Table/BooksTable.php

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

class BooksTable extends Table {
    // public function initialize(array $c): void
    // {
    //     parent::initialize($c);

    //     //ajoute le comportement pour qu'il s'occupe tout seul de created et modified
    //     $this->addBehavior('Timestamp');

    //     $this->belongsTo('Authors', [
    //         'foreignKey' => 'author_id',
    //         'joinType' => 'INNER'
    //     ]);
    // }

    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->addBehavior('Timestamp');

        $this->belongsTo('Authors', [
            'foreignKey' => 'author_id',
        ]);

        $this->belongsToMany('Genres', [
            'joinTable' => 'books_genres'
        ]);
    }

    public function validationDefault(Validator $validator): Validator {
        
        $validator
            ->maxLength('title', 100)
            ->notEmptyString('title');
        
        $validator
            ->notEmptyString('author_id');

        $validator
            ->allowEmptyDate('publish_date');
        
        $validator
            ->integer('pages')
            ->greaterThan('pages',0)
            ->allowEmptyString('pages');
        
        $validator
            ->allowEmptyString('summary');
        
        $validator
            ->maxLength('cover', 20)
            ->allowEmptyString('cover');

        return $validator;
    }
}