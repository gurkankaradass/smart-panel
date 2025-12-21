<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Item Düzenle</title>
</head>
<body>
    <h1>Item Düzenle</h1>

    <form method="post" action="/items/update/<?= $item['id'] ?>">
        <div>
            <label>Başlık</label><br>
            <input type="text" name="title" value="<?= esc($item['title']) ?>" required>
        </div>

        <div>
            <label>Açıklama</label><br>
            <textarea name="description"><?= esc($item['description']) ?></textarea>
        </div>

        <button type="submit">Güncelle</button>

        <a href="/items">Listeye Dön</a>
    </form>
</body>
</html>