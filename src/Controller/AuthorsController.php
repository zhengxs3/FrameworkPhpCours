<?php //src/Controller/AuthorsController.php

namespace App\Controller;

class AuthorsController extends AppController {

    public function beforeFilter(\Cake\Event\EventInterface $event) {
        parent::beforeFilter($event);

        $this->Authentication->addUnauthenticatedActions(['index','details']);
    }
    public function index() {
        //recupere la liste de toutes les recettes
        $authors = $this->Authors->find();

        //transmet la liste telle quelle
        $this->set(compact('authors'));
    }

    public function new() {
        $authors = $this->Authors->newEmptyEntity();

        //si on a recu les données (si on est en POST)
        if($this->request->is('post')) {
            //on place les infos données dans l'entité vode
            $authors = $this->Authors->patchEntity($authors, $this->request->getData());

            //on essaie de sauvegarder
            if($this->Authors->save($authors)) {
                //message de succes
                $this->Flash->success('Auteur enregistrée');

                //retour à la liste
                return $this->redirect(['action' => 'index']);
            }

            $this->Flash->error('sauvegarde impossible');
        } 

        $this->set(compact('authors'));
    }

    public function details($id = null) {
        $author = $this->Authors->get($id, ['contain' => ['Books']]);

        $newBook = $this->Authors->Books->newEmptyEntity();

        $this->set(compact('author', 'newBook'));
    }


}