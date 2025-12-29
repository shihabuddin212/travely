<?php $page_title = $page['title'] ?? 'Page'; ?>

<section class="py-16">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto bg-white rounded-lg shadow-md p-8">
            <h1 class="text-4xl font-bold mb-8 text-gray-900"><?= htmlspecialchars($page['title']) ?></h1>
            
            <div class="prose max-w-none text-gray-700">
                <?= $page['body_html'] ?>
            </div>
        </div>
    </div>
</section>
