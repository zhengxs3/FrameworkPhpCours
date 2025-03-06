<?php //template/Authors/detail.php ?>

<h1><?= $author->name ?></h1>

<h2>Ses livres</h2>

<ul>
    <?php foreach ($author->books as $b): ?>
        <li>
            <?= $this->Html->link($b->title,
            ['controller' => 'Books', 'action' => 'details', $b->id]
            ) ?>
        </li>
    <?php endforeach; ?>

    

</ul>


<h2> Ajouter un livre </h2>

<?= $this->Form->create($newBook, ['url' => ['controller' => 'Books', 'action' => 'new']]) ?>
    <?= $this->Form->control('title', ['label' => __('Titre'),'placeholder' => 'ex: Les misérables']); ?>

    <?= $this->Form->control('author_id', ['type' => 'hidde', 'value' => $author->id]) ?>

    <?= $this->Form->control('publish_date', ['label' => __('Date de publication')]); ?>

    <?= $this->Form->control('pages', ['label' => __('Nombre de pages')]); ?>

    <?= $this->Form->control('summary', ['label' => __('Résumé')]); ?>


<?= $this->Form->button(__('ajouter')) ?>
<?= $this->Form->end() ?>