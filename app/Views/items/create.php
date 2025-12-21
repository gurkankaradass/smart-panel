<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Item Ekleme</title>
</head>
<body>
    <h1>Yeni Item Ekleme</h1>

    <form method="post" action="/items/store">
        <div>
            <label>Başlık</label><br>
            <input type="text" name="title" required>
        </div>

        <div>
            <label>Açıklama</label><br>
            <textarea name="description"></textarea>
        </div>

        <button type="submit">Kaydet</button>
    </form>

    <a href="/items">Listeye Dön</a>
</body>
</html>