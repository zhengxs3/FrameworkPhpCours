<?php //template/Books/index.php ?>

<?php if(!empty($this->request->getAttribute('identity'))): ?>
    <?= $this->Html->link(__('Nouvel livre'), ['action' => 'new'], ['class' => 'button']) ?>
<?php endif; ?>

<h1>Tous les livres</h1>
<table>
    <thead>
        <th> <?=__('Id') ?> </th>
        <th> <?=__('Livre') ?> </th>
        <th> <?=__('Auteur') ?> </th>
        <th> <?=__('Date') ?> </th>
        <th> <?=__('Genres') ?> </th>
    </thead>
    <tbody>
        <?php foreach($list as $book): ?>
            <tr>
                <td><?= $book->id ?></td>
                <td><?= $book->title ?></td>
                <td><?= $this->Html->link($book->author->name, ['controller' => 'Authors', 'action' => 'details', $book->author->id]) ?></td>
                <td><?= $book->publish_date ?></td>
                <td>
                    <?php foreach ($book->genres as $g):  ?>
                        <?= $g->name ?> <br>
                    <?php endforeach; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>