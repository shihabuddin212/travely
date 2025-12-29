<?php $page_title = 'Search Bus Tickets'; ?>

<section class="py-8 bg-gray-50">
    <div class="container mx-auto px-4">
        <!-- Search Summary -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h1 class="text-2xl font-bold mb-4 text-gray-900">
                <?= htmlspecialchars($from) ?> → <?= htmlspecialchars($to) ?>
            </h1>
            <p class="text-gray-600">
                Journey Date: <?= htmlspecialchars($date) ?> | 
                <?= count($schedules) ?> buses found
            </p>
        </div>

        <!-- Bus Results -->
        <?php if (empty($schedules)): ?>
            <div class="bg-white rounded-lg shadow-md p-8 text-center">
                <div class="text-6xl mb-4">🚌</div>
                <h2 class="text-2xl font-bold mb-2 text-gray-900">No Buses Found</h2>
                <p class="text-gray-600 mb-6">Try searching for a different route or date.</p>
                <a href="/bus" class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
                    Search Again
                </a>
            </div>
        <?php else: ?>
            <div class="space-y-4">
                <?php foreach ($schedules as $schedule): ?>
                    <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
                        <div class="flex flex-wrap items-center justify-between gap-4">
                            <div class="flex-1">
                                <h3 class="text-xl font-bold text-gray-900"><?= htmlspecialchars($schedule['operator_name']) ?></h3>
                                <p class="text-sm text-gray-600"><?= htmlspecialchars($schedule['bus_type']) ?></p>
                            </div>
                            
                            <div class="text-center">
                                <div class="text-2xl font-bold text-gray-900"><?= date('h:i A', strtotime($schedule['departure_time'])) ?></div>
                                <div class="text-sm text-gray-600">Departure</div>
                            </div>
                            
                            <div class="text-center text-gray-400">
                                <div class="text-2xl">→</div>
                            </div>
                            
                            <div class="text-center">
                                <div class="text-2xl font-bold text-gray-900"><?= date('h:i A', strtotime($schedule['arrival_time'])) ?></div>
                                <div class="text-sm text-gray-600">Arrival</div>
                            </div>
                            
                            <div class="text-right">
                                <div class="text-2xl font-bold text-blue-600">৳<?= number_format($schedule['base_fare'], 0) ?></div>
                                <div class="text-sm text-gray-600">Per Seat</div>
                            </div>
                            
                            <a href="/bus/<?= $schedule['id'] ?>?date=<?= urlencode($date) ?>" 
                               class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition font-medium">
                                View Seats
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
