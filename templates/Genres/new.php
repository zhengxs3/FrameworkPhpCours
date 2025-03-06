<?php //template/Authors/new.php ?>

<h1> Ajouter un genre </h1>

<?= $this->Form->create($genres) ?>
    <?= $this->Form->control('name') ?>

<?= $this->Form->button(__('ajouter')) ?>
<?= $this->Form->end() ?>
