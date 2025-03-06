<?php //template/Authors/new.php ?>

<h1> Ajouter un auteur </h1>

<?= $this->Form->create($authors) ?>
    <?= $this->Form->control('name') ?>

<?= $this->Form->button(__('ajouter')) ?>
<?= $this->Form->end() ?>
