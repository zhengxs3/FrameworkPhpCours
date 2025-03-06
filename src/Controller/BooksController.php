<?php //src/Controller/BooksController.php

namespace App\Controller;

class BooksController extends AppController {

    public function beforeFilter(\Cake\Event\EventInterface $event) {
        parent::beforeFilter($event);

        $this->Authentication->addUnauthenticatedActions(['index','details']);
    }


    public function index() {
        //recupere la liste de toutes les recettes  
        $list = $this->Books->find()->contain(['Authors','Genres']);

        //transmet la liste telle quelle
        $this->set(compact('list'));
    }

    public function new() {
        $book = $this->Books->newEmptyEntity();

        //si on a recu les données (si on est en POST)
        if($this->request->is('post')) {
            //on place les infos données dans l'entité vode
            $book = $this->Books->patchEntity(
                $book, 
                $this->request->getData(),
                //on précise qu'il faut aussi enregistrer les infos le liaisons
                [
                    'associated' => ['Genres']
                ]
            );

            // debug($book);

            //on essaie de sauvegarder
            if($this->Books->save($book)) {
                //message de succes
                $this->Flash->success('Livre enregistrée');

                //retour à la liste
                return $this->redirect(['action' => 'index']);
            }

            $this->Flash->error('sauvegarde impossible');
        } 

        $listAuthors = $this->Books->Authors->find('list')->all();
        $genres = $this->Books->Genres->find('list');
        $this->set(compact('book', 'listAuthors','genres'));
    }

    public function details($id = null) {
        $book = $this->Books->get($id,['contain' => ['Authors']]);

        $this->set(compact('book'));
    }


}