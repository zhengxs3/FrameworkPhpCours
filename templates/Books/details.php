<?php //template/Books/detail.php ?>

<h1><?= $book->title ?></h1>

<h2>par <?= $this->Html->link($book->author->name, ['controller' => 'Authors', 'action' => 'details', $book->author_id]) ?> </h2>

<p><span class="label"> Date de publication </span>: <?= $book->publish_date ?> </p>
<p><span class="label"> Nombre de pages </span>: <?= $book->pages ?> </p>
<p><span class="label"> Résumé </span>: <?= $book->summary ?> </p>

<figure>
    <?= $this->Html->image($book->coverpath, ['alt' => $book->title]) ?>
</figure>

