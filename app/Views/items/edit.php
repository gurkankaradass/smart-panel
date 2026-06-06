<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Item Düzenle</title>
</head>

<body>
    <?= $this->extend('layouts/admin') ?>
    <?= $this->section('content') ?>
    <h1 class="text-2xl font-bold mb-4">Item Düzenle</h1>

    <form method="post" class="space-y-4" action="/items/update/<?= $item['id'] ?>">
        <div>
            <label class="block text-gray-700">Başlık</label><br>
            <input type="text" name="title" value="<?= esc($item['title']) ?>" class="border rounded p-2 w-full" required>
        </div>

        <div>
            <label class="block text-gray-700">Açıklama</label><br>
            <textarea name="description" class="border rounded p-2 w-full"><?= esc($item['description']) ?></textarea>
        </div>
        <div class="flex space-x-2">
            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Güncelle</button>
            <a href="/items" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Geri Dön</a>
        </div>
    </form>

    <?= $this->endSection() ?>
</body>

</html>