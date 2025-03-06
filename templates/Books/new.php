<?php //template/Books/new.php 

use PhpParser\Node\Stmt\Label;

?>

<h1> Ajouter un livre </h1>

<?= $this->Form->create($book) ?>
    <?= $this->Form->control('title', ['label' => __('Titre'),
    'placeholder' => 'ex: Les misérables']); ?>

    <?= $this->Form->control('author_id', ['options' => $listAuthors,
    'label' => __('Auteur')]) ?>

    <?= $this->Form->control('publish_date', ['label' => __('Date de publication')]); ?>

    <?= $this->Form->control('pages', ['label' => __('Nombre de pages')]); ?>

    <?= $this->Form->control('summary', ['label' => __('Résumé')]); ?>

    <?= $this->Form->control('cover', ['label' => __('cover')]); ?>

    <?= $this->Form->control('genres._ids', [
        'type' => 'select',
        'multiple' => 'checkbox',
        'options' => $genres
    ]); ?>



<?= $this->Form->button(__('ajouter')) ?>
<?= $this->Form->end() ?>