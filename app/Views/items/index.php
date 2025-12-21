<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Items</title>
</head>
<body>
    <h1>Item Listesi</h1>

    <?php if(empty($items)) : ?>
        <p>Henüz kayıt yok.</p>
        <?php else: ?>
            <ul>
                <?php foreach ($items as $item): ?>
                    <li>
                        <strong><?= esc($item['title'])?></strong>
                        <small><?= esc($item['description'])?></small>
                    </li>
                    
                    <a href="/items/edit/<?= $item['id'] ?>">Düzenle</a>

                    <form action="/items/delete/<?= $item['id'] ?>" method="post" style="display: inline">
                        <button type="submit" onclick='return confirm("Silmek istediğinize emin misiniz?")'>Sil</button>
                    </form>
                    <?php endforeach; ?>
            </ul>
            <?php endif; ?>
</body>
</html>