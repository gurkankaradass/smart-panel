<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Smart Panel' ?></title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <div class="flex">
        <!-- Sidebar -->
         <aside class="w-64 bg-gray-800 text-white min-h-screen p-4">
            <h1 class="text-xl font-bold mb-6">Smart Panel</h1>

            <nav class="space-y-2">
                <a href="/items" class="block px-3 py-2 rounded hover:bg-gray-700">
                    Items
                </a>
            </nav>
         </aside>

         <!-- Content -->
          <main class="flex-1 p-6">
            <?= $this->renderSection('content') ?>
          </main>
    </div>
</body>
</html>