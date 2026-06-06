<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Items</title>
</head>

<body>
    <?= $this->extend('/layouts/admin') ?>
    <?= $this->section('content') ?>

    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Item Listesi</h1>
        <a href="/items/create" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Yeni Ekle</a>
    </div>

    <?php if (empty($items)) : ?>
        <p>Henüz kayıt yok.</p>
    <?php else: ?>
        <ul class="space-y-2"
            x-data="sortableItems()"
            @dragover="dragOver($event)"
            @drop="dropItem">
            <?php foreach ($items as $item): ?>
                <li class="bg-white p-4 rounded shadow flex justify-between items-center cursor-move"
                    draggable="true"
                    @dragstart="dragStart($event)"
                    data-id="<?= $item['id'] ?>">
                    <div>
                        <strong><?= esc($item['title']) ?></strong>
                        <div class=" text-sm text-gray-500">
                            <small><?= esc($item['description']) ?></small>
                        </div>
                    </div>
                    <div class="space-x-2">
                        <a href="/items/edit/<?= $item['id'] ?>" class="text-blue-600 hover:underline">Düzenle</a>

                        <form action="/items/delete/<?= $item['id'] ?>" method="post" class="inline">
                            <button type="submit" onclick='return confirm("Silmek istediğinize emin misiniz?")' class="text-red-600 hover:underline">Sil</button>
                        </form>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
    <?= $this->endSection() ?>
</body>

</html>