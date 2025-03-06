
<?php if(!empty($this->request->getAttribute('identity'))): ?>
    <?= $this->Html->link(__('Nouvel acteur'), ['action' => 'new'], ['class' => 'button']) ?>
<?php endif; ?>

<h1>Tous les auteurs</h1>
<table>
    <thead>
        <th> <?=__('Auteur') ?> </th>
    </thead>
    <tbody>
        <?php foreach($authors as $author): ?>
            <tr>               
                <td><?= $this->Html->link(h($author->name),['action' => 'details', $author->id]) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>