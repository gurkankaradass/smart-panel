<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Smart Panel' ?></title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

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
            <?php if (session()->getFlashdata("success")): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    <?= session()->getFlashdata("success") ?>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata("error")): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <?= session()->getFlashdata("error") ?>
                </div>
            <?php endif; ?>
            <?= $this->renderSection('content') ?>
        </main>
    </div>
    <script>
        function sortableItems() {
            return {
                dragginEl: null,

                dragStart(e) {
                    this.dragginEl = e.target.closest('li');
                    e.dataTransfer.effectAllowed = 'move';
                },

                dragOver(e) {
                    e.preventDefault();
                    const target = e.target.closest('li');
                    if (target && target !== this.dragginEl) {
                        const rect = target.getBoundingClientRect();
                        const next = (e.clientY - rect.top) / (rect.bottom - rect.top) > 0.5;
                        // Elemanı görsel olarak listede kaydırır
                        target.parentNode.insertBefore(this.dragginEl, next ? target.nextSibling : target);
                    }
                },

                dropItem(targetId) {
                    // Görsel sıralama bittikten sonra yeni sıralamayı hesapla
                    const items = [...document.querySelectorAll('[data-id]')];
                    const data = items.map((el, index) => ({
                        id: el.getAttribute('data-id'),
                        position: index + 1
                    }));

                    fetch('/items/reorder', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            },
                            body: JSON.stringify(data)
                        })
                        .then(res => res.json())
                        .then(res => {
                            console.log('Sıralama kaydedildi');
                            // location.reload();
                        });
                }
            }
        }
    </script>
</body>

</html>