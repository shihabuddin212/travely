<?php $page_title = 'Home'; ?>

<!-- Hero Section with Search -->
<section class="relative bg-gradient-to-r from-blue-600 to-blue-800 text-white py-20">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto text-center mb-12">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">আপনার ভ্রমণ শুরু হোক এখানে</h1>
            <p class="text-xl text-blue-100">বাস টিকেট, ট্যুর পরিকল্পনা এবং হোটেল বুকিং - সবকিছু এক জায়গায়</p>
        </div>

        <!-- Search Tabs -->
        <div class="max-w-5xl mx-auto bg-white rounded-lg shadow-2xl p-6" x-data="{ tab: 'bus' }">
            <!-- Tab Headers -->
            <div class="flex flex-wrap gap-2 mb-6 border-b pb-4">
                <button @click="tab = 'bus'" 
                        :class="tab === 'bus' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700'"
                        class="px-6 py-3 rounded-lg font-medium transition">
                    🚌 Bus Tickets
                </button>
                <button @click="tab = 'tours'" 
                        :class="tab === 'tours' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700'"
                        class="px-6 py-3 rounded-lg font-medium transition">
                    🏖️ Tour Packages
                </button>
                <button @click="tab = 'hotels'" 
                        :class="tab === 'hotels' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700'"
                        class="px-6 py-3 rounded-lg font-medium transition">
                    🏨 Hotels
                </button>
            </div>

            <!-- Bus Search Form -->
            <form x-show="tab === 'bus'" action="/bus" method="GET" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">From</label>
                        <input type="text" name="from" placeholder="Dhaka" required
                               class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500 text-gray-900">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">To</label>
                        <input type="text" name="to" placeholder="Chittagong" required
                               class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500 text-gray-900">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Journey Date</label>
                        <input type="date" name="date" required
                               class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500 text-gray-900">
                    </div>
                    <div class="flex items-end">
                        <button type="submit" 
                                class="w-full bg-blue-600 text-white py-3 rounded-lg font-medium hover:bg-blue-700 transition">
                            Search Buses
                        </button>
                    </div>
                </div>
            </form>

            <!-- Tour Search Form -->
            <form x-show="tab === 'tours'" x-cloak action="/tours" method="GET" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Destination</label>
                        <input type="text" name="destination" placeholder="Cox's Bazar"
                               class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500 text-gray-900">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Duration</label>
                        <select name="duration" class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500 text-gray-900">
                            <option value="">Any Duration</option>
                            <option value="1-2">1-2 Days</option>
                            <option value="3-5">3-5 Days</option>
                            <option value="6+">6+ Days</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Budget (Per Person)</label>
                        <select name="budget" class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500 text-gray-900">
                            <option value="">Any Budget</option>
                            <option value="0-5000">Under ৳5,000</option>
                            <option value="5000-10000">৳5,000 - ৳10,000</option>
                            <option value="10000+">৳10,000+</option>
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button type="submit" 
                                class="w-full bg-blue-600 text-white py-3 rounded-lg font-medium hover:bg-blue-700 transition">
                            Search Tours
                        </button>
                    </div>
                </div>
            </form>

            <!-- Hotel Search Form -->
            <form x-show="tab === 'hotels'" x-cloak action="/hotels" method="GET" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">City</label>
                        <input type="text" name="city" placeholder="Dhaka" required
                               class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500 text-gray-900">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Check-in</label>
                        <input type="date" name="checkin" required
                               class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500 text-gray-900">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Check-out</label>
                        <input type="date" name="checkout" required
                               class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500 text-gray-900">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Guests</label>
                        <input type="number" name="guests" value="2" min="1" max="10"
                               class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500 text-gray-900">
                    </div>
                    <div class="flex items-end">
                        <button type="submit" 
                                class="w-full bg-blue-600 text-white py-3 rounded-lg font-medium hover:bg-blue-700 transition">
                            Search Hotels
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- Popular Tour Packages / জনপ্রিয় গন্তব্য -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">জনপ্রিয় গন্তব্য</h2>
            <p class="text-lg text-gray-600">বাংলাদেশের সেরা ট্যুর প্যাকেজ - আপনার স্বপ্নের ভ্রমণ এখন আরও সহজ</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            <?php
            $tourPackages = [
                [
                    'name' => 'কক্সবাজার',
                    'subtitle' => 'Beach & Sea',
                    'description' => 'বিশ্বের দীর্ঘতম সমুদ্র সৈকত, সানসেট ও ওয়াটার স্পোর্টস',
                    'price' => '3,500',
                    'image' => 'https://images.unsplash.com/photo-1559827260-dc66d52bef19?w=800&q=80',
                    'icon' => '🌊',
                    'badge' => false
                ],
                [
                    'name' => 'সুন্দরবন',
                    'subtitle' => 'Mangrove Forest',
                    'description' => 'ম্যানগ্রোভ জঙ্গল, বোট সাফারি ও রয়েল বেঙ্গল টাইগার',
                    'price' => '4,200',
                    'image' => 'https://images.unsplash.com/photo-1615729947596-a598e5de0ab3?w=800&q=80',
                    'icon' => '🌿',
                    'badge' => false
                ],
                [
                    'name' => 'সাজেক ভ্যালি',
                    'subtitle' => 'Hills & Valley',
                    'description' => 'মেঘের রাজ্য, পাহাড়ি সৌন্দর্য ও সানরাইজ/সানসেট',
                    'price' => '5,800',
                    'image' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=800&q=80',
                    'icon' => '⛰️',
                    'badge' => false
                ],
                [
                    'name' => 'রাঙ্গামাটি',
                    'subtitle' => 'Lake & Tribal Culture',
                    'description' => 'কাপ্তাই লেক, হ্যাঙ্গিং ব্রিজ ও আদিবাসী সংস্কৃতি',
                    'price' => '3,800',
                    'image' => 'https://images.unsplash.com/photo-1439066615861-d1af74d74000?w=800&q=80',
                    'icon' => '✨',
                    'badge' => 'নতুন'
                ],
                [
                    'name' => 'টাঙ্গুয়ার হাওর',
                    'subtitle' => 'Wetland & Birds',
                    'description' => 'জলাভূমি, হাজারো পাখি ও শান্ত বোট রাইড',
                    'price' => '4,500',
                    'image' => 'https://images.unsplash.com/photo-1535338454770-6988c2c79734?w=800&q=80',
                    'icon' => '🦅',
                    'badge' => 'নতুন'
                ],
                [
                    'name' => 'পতেঙ্গা ও চট্টগ্রাম',
                    'subtitle' => 'Beach & City',
                    'description' => 'সমুদ্র সৈকত, শহরের ভাইব ও পোর্ট ভিউ',
                    'price' => '2,800',
                    'image' => 'https://images.unsplash.com/photo-1480714378408-67cf0d13bc1b?w=800&q=80',
                    'icon' => '🏙️',
                    'badge' => 'নতুন'
                ],
                [
                    'name' => 'সিলেট',
                    'subtitle' => 'Tea Gardens & Waterfalls',
                    'description' => 'সবুজ চা বাগান, জলপ্রপাত ও প্রকৃতির অভিজ্ঞতা',
                    'price' => '4,000',
                    'image' => 'https://images.unsplash.com/photo-1563789031959-4c02bcb41319?w=800&q=80',
                    'icon' => '☕',
                    'badge' => 'নতুন'
                ],
                [
                    'name' => 'সীতাকুণ্ড',
                    'subtitle' => 'Hills & Eco Park',
                    'description' => 'পাহাড়ি ইকো পার্ক, হাইকিং ও প্রকৃতির কোলে রিল্যাক্স',
                    'price' => '3,200',
                    'image' => 'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?w=800&q=80',
                    'icon' => '🏞️',
                    'badge' => 'নতুন'
                ],
                [
                    'name' => 'বান্দরবান',
                    'subtitle' => 'Hill Trekking Adventure',
                    'description' => 'পাহাড়ি ট্রেকিং, অ্যাডভেঞ্চার ও প্রাকৃতিক সৌন্দর্য',
                    'price' => '6,500',
                    'image' => 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?w=800&q=80',
                    'icon' => '🥾',
                    'badge' => 'নতুন'
                ],
                [
                    'name' => 'সেন্ট মার্টিন',
                    'subtitle' => 'Coral Island & Sea',
                    'description' => 'কোরাল দ্বীপ, স্বচ্ছ নীল জল ও সমুদ্র সৈকত',
                    'price' => '7,200',
                    'image' => 'https://images.unsplash.com/photo-1559827260-dc66d52bef19?w=800&q=80',
                    'icon' => '🏝️',
                    'badge' => 'নতুন'
                ],
            ];
            
            foreach ($tourPackages as $package): ?>
                <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 group">
                    <!-- Tour Image Header with Real Photos -->
                    <div class="relative h-56 overflow-hidden">
                        <img src="<?= htmlspecialchars($package['image']) ?>" 
                             alt="<?= htmlspecialchars($package['name']) ?>"
                             class="w-full h-full object-cover transform transition-transform duration-500 group-hover:scale-110"
                             loading="lazy">
                        
                        <!-- Dark overlay for better text visibility -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent"></div>
                        
                        <!-- Icon Badge (Top Left) -->
                        <div class="absolute top-4 left-4 bg-white/95 backdrop-blur-sm p-3 rounded-full shadow-lg">
                            <span class="text-3xl"><?= $package['icon'] ?></span>
                        </div>
                        
                        <!-- New Badge (Top Right) -->
                        <?php if ($package['badge']): ?>
                            <span class="absolute top-4 right-4 bg-gradient-to-r from-green-500 to-green-600 text-white text-xs font-bold px-4 py-2 rounded-full shadow-lg animate-pulse">
                                ✨ <?= $package['badge'] ?>
                            </span>
                        <?php endif; ?>
                        
                        <!-- Location Name (Bottom) -->
                        <div class="absolute bottom-4 left-4 right-4">
                            <h3 class="text-2xl font-bold text-white drop-shadow-lg"><?= $package['name'] ?></h3>
                            <p class="text-sm text-white/90 font-medium mt-1"><?= $package['subtitle'] ?></p>
                        </div>
                    </div>
                    
                    <!-- Content -->
                    <div class="p-5">
                        <p class="text-sm text-gray-600 mb-4 line-clamp-2 leading-relaxed"><?= $package['description'] ?></p>
                        
                        <!-- Price & CTA -->
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs text-gray-500">থেকে শুরু</p>
                                <p class="text-2xl font-bold text-blue-600">৳<?= $package['price'] ?></p>
                            </div>
                            <a href="/tours?destination=<?= urlencode($package['name']) ?>" 
                               class="bg-blue-600 text-white px-5 py-2.5 rounded-lg font-semibold hover:bg-blue-700 transition-colors shadow-md hover:shadow-lg">
                                Book Now
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <!-- View All Tours Button -->
        <div class="text-center mt-12">
            <a href="/tours" class="inline-block bg-blue-600 text-white px-8 py-4 rounded-lg text-lg font-semibold hover:bg-blue-700 transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                সব ট্যুর প্যাকেজ দেখুন →
            </a>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="py-16 bg-gray-100">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-12 text-gray-900">কেন আমাদের বেছে নেবেন?</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="text-center">
                <div class="text-5xl mb-4">💯</div>
                <h3 class="font-bold text-lg mb-2 text-gray-900">Trusted Platform</h3>
                <p class="text-gray-600">হাজারো খুশি গ্রাহক</p>
            </div>
            <div class="text-center">
                <div class="text-5xl mb-4">⚡</div>
                <h3 class="font-bold text-lg mb-2 text-gray-900">Instant Booking</h3>
                <p class="text-gray-600">তাৎক্ষণিক কনফার্মেশন</p>
            </div>
            <div class="text-center">
                <div class="text-5xl mb-4">💳</div>
                <h3 class="font-bold text-lg mb-2 text-gray-900">Secure Payment</h3>
                <p class="text-gray-600">নিরাপদ পেমেন্ট সিস্টেম</p>
            </div>
            <div class="text-center">
                <div class="text-5xl mb-4">🎧</div>
                <h3 class="font-bold text-lg mb-2 text-gray-900">24/7 Support</h3>
                <p class="text-gray-600">সর্বদা আপনার সেবায়</p>
            </div>
        </div>
    </div>
</section>

<!-- Admission Bus Tickets -->
<section id="admission-bus-tickets" class="py-16 scroll-mt-20">
    <div class="container mx-auto px-4">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-gray-900 mb-3">Admission Bus Tickets</h2>
            <p class="text-gray-600">ভর্তি পরীক্ষার জন্য বিশেষ বাস সেবা - আরামদায়ক ও নিরাপদ যাত্রা</p>
        </div>

        <!-- Filter Section -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <select id="filterFrom" class="px-4 py-3 border rounded-lg focus:ring-2 focus:ring-green-500 text-gray-900">
                    <option value="">From</option>
                    <option value="Comilla">Comilla</option>
                </select>
                <select id="filterTo" class="px-4 py-3 border rounded-lg focus:ring-2 focus:ring-green-500 text-gray-900">
                    <option value="">To</option>
                    <option value="Dhaka University">Dhaka University</option>
                    <option value="Jahangirnagar University">Jahangirnagar University</option>
                    <option value="Chittagong University">Chittagong University</option>
                    <option value="Rajshahi University">Rajshahi University</option>
                </select>
                <select id="filterUnit" class="px-4 py-3 border rounded-lg focus:ring-2 focus:ring-green-500 text-gray-900">
                    <option value="">Select Unit</option>
                    <option value="A">A</option>
                    <option value="B">B</option>
                    <option value="C">C</option>
                    <option value="D">D</option>
                </select>
                <button onclick="resetFilters()" class="bg-red-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-red-700 transition">
                    Reset All
                </button>
            </div>
        </div>

        <!-- Admission Bus Tickets Table -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gradient-to-r from-green-600 to-green-700 text-white">
                        <tr>
                            <th class="px-6 py-4 text-left font-semibold">From</th>
                            <th class="px-6 py-4 text-left font-semibold">To</th>
                            <th class="px-6 py-4 text-left font-semibold">Unit</th>
                            <th class="px-6 py-4 text-left font-semibold">Bus Type</th>
                            <th class="px-6 py-4 text-left font-semibold">Journey Date</th>
                            <th class="px-6 py-4 text-left font-semibold">Exam Date</th>
                            <th class="px-6 py-4 text-left font-semibold">Ticket Booking</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200" id="busTicketsTable">
                        <?php
                        $admissionBuses = [
                            ['from' => 'Comilla', 'to' => 'Dhaka University', 'unit' => 'A', 'type' => 'Non AC', 'journey' => '20-Dec-25', 'exam' => '20-Dec-25'],
                            ['from' => 'Comilla', 'to' => 'Jahangirnagar University', 'unit' => 'C', 'type' => 'Non AC', 'journey' => '21-Dec-25', 'exam' => '21-Dec-25'],
                            ['from' => 'Comilla', 'to' => 'Jahangirnagar University', 'unit' => 'D (Male) & C1', 'type' => 'Non AC', 'journey' => '23-Dec-25', 'exam' => '23-Dec-25'],
                            ['from' => 'Comilla', 'to' => 'Jahangirnagar University', 'unit' => 'D (Female)', 'type' => 'Non AC', 'journey' => '24-Dec-25', 'exam' => '24-Dec-25'],
                            ['from' => 'Comilla', 'to' => 'Jahangirnagar University', 'unit' => 'A(Female) & IBA', 'type' => 'Non AC', 'journey' => '28-Dec-25', 'exam' => '28-Dec-25'],
                            ['from' => 'Comilla', 'to' => 'Jahangirnagar University', 'unit' => 'A (Male)', 'type' => 'Non AC', 'journey' => '29-Dec-25', 'exam' => '29-Dec-25'],
                            ['from' => 'Comilla', 'to' => 'Chittagong University', 'unit' => 'A', 'type' => 'Non AC', 'journey' => '02-Jan-26', 'exam' => '02-Jan-26'],
                            ['from' => 'Comilla', 'to' => 'Chittagong University(Dhaka Centre)', 'unit' => 'A', 'type' => 'Non AC', 'journey' => '02-Jan-26', 'exam' => '02-Jan-26'],
                            ['from' => 'Comilla', 'to' => 'Chittagong University', 'unit' => 'B', 'type' => 'Non AC', 'journey' => '10-Jan-26', 'exam' => '10-Jan-26'],
                            ['from' => 'Comilla', 'to' => 'Chittagong University(Dhaka Centre)', 'unit' => 'B', 'type' => 'Non AC', 'journey' => '10-Jan-26', 'exam' => '10-Jan-26'],
                            ['from' => 'Comilla', 'to' => 'Chittagong University', 'unit' => 'D', 'type' => 'Non AC', 'journey' => '03-Jan-26', 'exam' => '03-Jan-26'],
                            ['from' => 'Comilla', 'to' => 'Chittagong University(Dhaka Centre)', 'unit' => 'D', 'type' => 'Non AC', 'journey' => '03-Jan-26', 'exam' => '03-Jan-26'],
                            ['from' => 'Comilla', 'to' => 'Rajshahi University(Dhaka Centre)', 'unit' => 'C', 'type' => 'Non AC', 'journey' => '16-Jan-26', 'exam' => '16-Jan-26'],
                            ['from' => 'Comilla', 'to' => 'Rajshahi University(Dhaka Centre)', 'unit' => 'A', 'type' => 'Non AC', 'journey' => '17-Jan-26', 'exam' => '17-Jan-26'],
                            ['from' => 'Comilla', 'to' => 'Rajshahi University(Dhaka Centre)', 'unit' => 'B', 'type' => 'Non AC', 'journey' => '24-Jan-26', 'exam' => '24-Jan-26'],
                        ];
                        
                        foreach ($admissionBuses as $bus): ?>
                            <tr class="hover:bg-blue-50 transition-colors cursor-pointer" 
                                data-from="<?= htmlspecialchars($bus['from']) ?>" 
                                data-to="<?= htmlspecialchars($bus['to']) ?>" 
                                data-unit="<?= htmlspecialchars($bus['unit']) ?>">
                                <td class="px-6 py-4 text-gray-900 font-medium"><?= htmlspecialchars($bus['from']) ?></td>
                                <td class="px-6 py-4 text-gray-900"><?= htmlspecialchars($bus['to']) ?></td>
                                <td class="px-6 py-4 text-gray-700"><?= htmlspecialchars($bus['unit']) ?></td>
                                <td class="px-6 py-4 text-gray-700"><?= htmlspecialchars($bus['type']) ?></td>
                                <td class="px-6 py-4 text-gray-700"><?= htmlspecialchars($bus['journey']) ?></td>
                                <td class="px-6 py-4 text-gray-700"><?= htmlspecialchars($bus['exam']) ?></td>
                                <td class="px-6 py-4">
                                    <a href="https://wa.me/8801944605000?text=Hello, I want to book Admission Bus Ticket from <?= urlencode($bus['from']) ?> to <?= urlencode($bus['to']) ?> (Unit: <?= urlencode($bus['unit']) ?>, Date: <?= urlencode($bus['journey']) ?>)" 
                                       target="_blank"
                                       class="inline-block bg-red-600 text-white px-5 py-2 rounded-lg font-semibold hover:bg-red-700 transition-all shadow-md hover:shadow-lg">
                                        Book
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- WhatsApp Contact Button -->
        <div class="mt-8 text-center bg-gradient-to-r from-green-500 to-green-600 rounded-lg p-6 shadow-lg">
            <div class="flex items-center justify-center gap-3 text-white">
                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                </svg>
                <div class="text-left">
                    <p class="text-sm font-medium">রেজিস্ট্রেশনের জন্য হোয়াটসঅ্যাপে বুক করুন এবং কিছু বুঝে না আসলে কল করুন</p>
                    <a href="https://wa.me/8801944605000" target="_blank" class="text-xl font-bold hover:underline">📱 01944605000</a>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Filter functionality for Admission Bus Tickets
function filterTable() {
    const filterFrom = document.getElementById('filterFrom').value.toLowerCase();
    const filterTo = document.getElementById('filterTo').value.toLowerCase();
    const filterUnit = document.getElementById('filterUnit').value.toLowerCase();
    const rows = document.querySelectorAll('#busTicketsTable tr');
    
    rows.forEach(row => {
        const from = row.dataset.from?.toLowerCase() || '';
        const to = row.dataset.to?.toLowerCase() || '';
        const unit = row.dataset.unit?.toLowerCase() || '';
        
        const matchFrom = !filterFrom || from.includes(filterFrom);
        const matchTo = !filterTo || to.includes(filterTo);
        const matchUnit = !filterUnit || unit.includes(filterUnit);
        
        if (matchFrom && matchTo && matchUnit) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

function resetFilters() {
    document.getElementById('filterFrom').value = '';
    document.getElementById('filterTo').value = '';
    document.getElementById('filterUnit').value = '';
    filterTable();
}

// Add event listeners
document.getElementById('filterFrom')?.addEventListener('change', filterTable);
document.getElementById('filterTo')?.addEventListener('change', filterTable);
document.getElementById('filterUnit')?.addEventListener('change', filterTable);
</script>

<!-- Hotel Booking System -->
<section id="hotel-booking" class="py-16 bg-gradient-to-br from-blue-50 to-indigo-50 scroll-mt-20">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">🏨 Hotel Booking System</h2>
            <p class="text-lg text-gray-600">আরামদায়ক থাকার ব্যবস্থা - সেরা মূল্যে সেরা হোটেল</p>
        </div>

        <!-- Search & Filter Section -->
        <div class="max-w-6xl mx-auto bg-white rounded-2xl shadow-2xl p-8 mb-12">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">📍 Location</label>
                    <select id="hotelLocation" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition text-gray-900">
                        <option value="">All Locations</option>
                        <option value="Dhaka">Dhaka</option>
                        <option value="Chittagong">Chittagong</option>
                        <option value="Cox's Bazar">Cox's Bazar</option>
                        <option value="Sylhet">Sylhet</option>
                        <option value="Bandarban">Bandarban</option>
                        <option value="Rangamati">Rangamati</option>
                        <option value="Sajek">Sajek Valley</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">⭐ Star Rating</label>
                    <select id="hotelRating" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition text-gray-900">
                        <option value="">All Ratings</option>
                        <option value="5">5 Star</option>
                        <option value="4">4 Star</option>
                        <option value="3">3 Star</option>
                        <option value="2">2 Star</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">💰 Price Range</label>
                    <select id="hotelPrice" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition text-gray-900">
                        <option value="">All Prices</option>
                        <option value="budget">Budget (৳1000-2000)</option>
                        <option value="mid">Mid Range (৳2000-5000)</option>
                        <option value="luxury">Luxury (৳5000+)</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <button onclick="resetHotelFilters()" class="w-full bg-gradient-to-r from-red-600 to-red-700 text-white px-6 py-3 rounded-lg font-semibold hover:from-red-700 hover:to-red-800 transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                        🔄 Reset
                    </button>
                </div>
            </div>
        </div>

        <!-- Hotel Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="hotelCardsGrid">
            <?php
            $hotels = [
                [
                    'name' => 'Royal Tulip Sea Pearl Beach Resort',
                    'location' => "Cox's Bazar",
                    'rating' => 5,
                    'price' => '8,500',
                    'image' => 'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=800&q=80',
                    'features' => ['Sea View', 'Swimming Pool', 'Restaurant', 'WiFi'],
                    'category' => 'luxury'
                ],
                [
                    'name' => 'Hotel Radisson Blu Dhaka',
                    'location' => 'Dhaka',
                    'rating' => 5,
                    'price' => '12,000',
                    'image' => 'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?w=800&q=80',
                    'features' => ['City View', 'Gym', 'Spa', 'Restaurant'],
                    'category' => 'luxury'
                ],
                [
                    'name' => 'Grand Sultan Tea Resort',
                    'location' => 'Sylhet',
                    'rating' => 4,
                    'price' => '4,500',
                    'image' => 'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?w=800&q=80',
                    'features' => ['Tea Garden View', 'Restaurant', 'WiFi', 'Parking'],
                    'category' => 'mid'
                ],
                [
                    'name' => 'Hotel Agrabad Chittagong',
                    'location' => 'Chittagong',
                    'rating' => 4,
                    'price' => '3,800',
                    'image' => 'https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?w=800&q=80',
                    'features' => ['AC Rooms', 'Restaurant', 'WiFi', 'Parking'],
                    'category' => 'mid'
                ],
                [
                    'name' => 'Nilachal Hotel Bandarban',
                    'location' => 'Bandarban',
                    'rating' => 3,
                    'price' => '2,500',
                    'image' => 'https://images.unsplash.com/photo-1571896349842-33c89424de2d?w=800&q=80',
                    'features' => ['Hill View', 'Restaurant', 'WiFi', 'Garden'],
                    'category' => 'mid'
                ],
                [
                    'name' => 'Parjatan Motel Rangamati',
                    'location' => 'Rangamati',
                    'rating' => 3,
                    'price' => '2,200',
                    'image' => 'https://images.unsplash.com/photo-1564501049412-61c2a3083791?w=800&q=80',
                    'features' => ['Lake View', 'Restaurant', 'Boat Service', 'WiFi'],
                    'category' => 'mid'
                ],
                [
                    'name' => 'Hotel Sea Crown',
                    'location' => "Cox's Bazar",
                    'rating' => 4,
                    'price' => '5,500',
                    'image' => 'https://images.unsplash.com/photo-1582719508461-905c673771fd?w=800&q=80',
                    'features' => ['Beach View', 'Pool', 'Restaurant', 'WiFi'],
                    'category' => 'luxury'
                ],
                [
                    'name' => 'Sajek Resort',
                    'location' => 'Sajek',
                    'rating' => 3,
                    'price' => '3,500',
                    'image' => 'https://images.unsplash.com/photo-1587061949409-02df41d5e562?w=800&q=80',
                    'features' => ['Cloud View', 'Restaurant', 'Bonfire', 'WiFi'],
                    'category' => 'mid'
                ],
                [
                    'name' => 'Hotel Noorjahan Dhaka',
                    'location' => 'Dhaka',
                    'rating' => 3,
                    'price' => '1,800',
                    'image' => 'https://images.unsplash.com/photo-1549294413-26f195200c16?w=800&q=80',
                    'features' => ['AC Rooms', 'Restaurant', 'WiFi', 'Lift'],
                    'category' => 'budget'
                ],
            ];
            
            foreach ($hotels as $hotel): ?>
                <div class="hotel-card bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2" 
                     data-location="<?= htmlspecialchars($hotel['location']) ?>" 
                     data-rating="<?= $hotel['rating'] ?>"
                     data-category="<?= $hotel['category'] ?>">
                    
                    <!-- Hotel Image/Icon with Gradient -->
                    <div class="relative h-56 overflow-hidden group">
                        <img src="<?= htmlspecialchars($hotel['image']) ?>" 
                             alt="<?= htmlspecialchars($hotel['name']) ?>"
                             class="w-full h-full object-cover transform transition-transform duration-500 group-hover:scale-110"
                             loading="lazy">
                        <!-- Overlay gradient for better text visibility -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-black/20"></div>
                        
                        <!-- Star Rating Badge -->
                        <div class="absolute top-4 right-4 bg-white px-3 py-1.5 rounded-full shadow-lg flex items-center gap-1 z-10">
                            <span class="text-yellow-500 font-bold text-sm"><?= $hotel['rating'] ?>⭐</span>
                        </div>
                        <!-- Location Badge -->
                        <div class="absolute bottom-4 left-4 bg-white/95 backdrop-blur-sm px-4 py-1.5 rounded-full shadow-md z-10">
                            <span class="text-sm font-semibold text-gray-800">📍 <?= htmlspecialchars($hotel['location']) ?></span>
                        </div>
                    </div>
                    
                    <!-- Hotel Details -->
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-3 line-clamp-2"><?= htmlspecialchars($hotel['name']) ?></h3>
                        
                        <!-- Features -->
                        <div class="flex flex-wrap gap-2 mb-4">
                            <?php foreach (array_slice($hotel['features'], 0, 4) as $feature): ?>
                                <span class="bg-blue-50 text-blue-700 text-xs px-3 py-1 rounded-full font-medium">
                                    <?= htmlspecialchars($feature) ?>
                                </span>
                            <?php endforeach; ?>
                        </div>
                        
                        <!-- Price & Booking -->
                        <div class="flex items-center justify-between pt-4 border-t">
                            <div>
                                <p class="text-xs text-gray-500 mb-1">Per Night থেকে</p>
                                <p class="text-2xl font-bold text-blue-600">৳<?= $hotel['price'] ?></p>
                            </div>
                            <a href="https://wa.me/8801944605000?text=Hello, I want to book <?= urlencode($hotel['name']) ?> in <?= urlencode($hotel['location']) ?> (Price: ৳<?= urlencode($hotel['price']) ?> per night)" 
                               target="_blank"
                               class="bg-gradient-to-r from-blue-600 to-blue-700 text-white px-6 py-3 rounded-xl font-semibold hover:from-blue-700 hover:to-blue-800 transition-all shadow-md hover:shadow-xl transform hover:-translate-y-0.5 flex items-center gap-2">
                                <span>Book Now</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- WhatsApp Contact for Hotels -->
        <div class="mt-12 text-center bg-gradient-to-r from-blue-600 to-indigo-600 rounded-2xl p-8 shadow-2xl">
            <div class="max-w-3xl mx-auto">
                <h3 class="text-2xl font-bold text-white mb-4">🏨 হোটেল বুকিং সহায়তা</h3>
                <p class="text-blue-100 mb-6">আপনার পছন্দের হোটেল বুকিং দিতে এখনই হোয়াটসঅ্যাপে যোগাযোগ করুন</p>
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                    <a href="https://wa.me/8801944605000?text=Hello, I need help with hotel booking" 
                       target="_blank"
                       class="bg-white text-blue-600 px-8 py-4 rounded-xl font-bold hover:bg-blue-50 transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-1 flex items-center gap-3">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                        </svg>
                        <span>হোয়াটসঅ্যাপে যোগাযোগ করুন</span>
                    </a>
                    <a href="tel:+8801944605000" 
                       class="bg-green-500 text-white px-8 py-4 rounded-xl font-bold hover:bg-green-600 transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-1 flex items-center gap-3">
                        <span>📱</span>
                        <span>01944605000</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Hotel Booking Filter System
function filterHotels() {
    const location = document.getElementById('hotelLocation')?.value.toLowerCase() || '';
    const rating = document.getElementById('hotelRating')?.value || '';
    const priceCategory = document.getElementById('hotelPrice')?.value || '';
    
    const hotelCards = document.querySelectorAll('.hotel-card');
    
    hotelCards.forEach(card => {
        const cardLocation = card.dataset.location?.toLowerCase() || '';
        const cardRating = card.dataset.rating || '';
        const cardCategory = card.dataset.category || '';
        
        const matchLocation = !location || cardLocation.includes(location);
        const matchRating = !rating || cardRating === rating;
        const matchPrice = !priceCategory || cardCategory === priceCategory;
        
        if (matchLocation && matchRating && matchPrice) {
            card.style.display = '';
            card.classList.add('animate-fadeIn');
        } else {
            card.style.display = 'none';
        }
    });
}

function resetHotelFilters() {
    document.getElementById('hotelLocation').value = '';
    document.getElementById('hotelRating').value = '';
    document.getElementById('hotelPrice').value = '';
    filterHotels();
}

// Add event listeners for hotel filters
document.getElementById('hotelLocation')?.addEventListener('change', filterHotels);
document.getElementById('hotelRating')?.addEventListener('change', filterHotels);
document.getElementById('hotelPrice')?.addEventListener('change', filterHotels);
</script>

<!-- Domestic Air Ticket Section -->
<section id="domestic-air-ticket" class="py-16 bg-gradient-to-b from-sky-50 to-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">✈️ Domestic Air Ticket</h2>
            <p class="text-gray-600 text-lg">দ্রুত এবং নিরাপদে দেশের যেকোনো প্রান্তে উড়ান বুক করুন</p>
        </div>

        <!-- Flight Search Form -->
        <div class="max-w-4xl mx-auto bg-white rounded-xl shadow-lg p-8 mb-12">
            <form action="/flights/search" method="GET" class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- From City -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">🛫 From</label>
                        <select name="from" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            <option value="">Select Departure City</option>
                            <option value="DAC">Dhaka (DAC)</option>
                            <option value="CGP">Chittagong (CGP)</option>
                            <option value="CXB">Cox's Bazar (CXB)</option>
                            <option value="ZYL">Sylhet (ZYL)</option>
                            <option value="JSR">Jashore (JSR)</option>
                            <option value="RJH">Rajshahi (RJH)</option>
                            <option value="BZL">Barisal (BZL)</option>
                            <option value="SPD">Saidpur (SPD)</option>
                        </select>
                    </div>

                    <!-- To City -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">🛬 To</label>
                        <select name="to" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            <option value="">Select Destination City</option>
                            <option value="DAC">Dhaka (DAC)</option>
                            <option value="CGP">Chittagong (CGP)</option>
                            <option value="CXB">Cox's Bazar (CXB)</option>
                            <option value="ZYL">Sylhet (ZYL)</option>
                            <option value="JSR">Jashore (JSR)</option>
                            <option value="RJH">Rajshahi (RJH)</option>
                            <option value="BZL">Barisal (BZL)</option>
                            <option value="SPD">Saidpur (SPD)</option>
                        </select>
                    </div>

                    <!-- Travel Date -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">📅 Travel Date</label>
                        <input type="date" name="date" required min="<?= date('Y-m-d') ?>"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>

                    <!-- Passengers -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">👥 Passengers</label>
                        <select name="passengers" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            <option value="1">1 Passenger</option>
                            <option value="2">2 Passengers</option>
                            <option value="3">3 Passengers</option>
                            <option value="4">4 Passengers</option>
                            <option value="5">5 Passengers</option>
                            <option value="6+">6+ Passengers</option>
                        </select>
                    </div>

                    <!-- Fare Class -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">💺 Fare Class</label>
                        <select name="class" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            <option value="economy">Economy</option>
                            <option value="business">Business</option>
                        </select>
                    </div>

                    <!-- Trip Type -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">🔄 Trip Type</label>
                        <select name="trip_type" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            <option value="one-way">One Way</option>
                            <option value="round-trip">Round Trip</option>
                        </select>
                    </div>
                </div>

                <div class="flex gap-4">
                    <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-4 rounded-lg font-semibold text-lg transition shadow-lg">
                        🔍 Search Flights
                    </button>
                    <a href="https://wa.me/8801944605000?text=I%20want%20to%20book%20a%20domestic%20flight" target="_blank"
                       class="flex-1 bg-green-600 hover:bg-green-700 text-white py-4 rounded-lg font-semibold text-lg transition shadow-lg text-center">
                        💬 Book via WhatsApp
                    </a>
                </div>
            </form>
        </div>

        <!-- Airlines -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 max-w-5xl mx-auto">
            <div class="bg-white p-6 rounded-lg shadow text-center">
                <div class="text-4xl mb-2">✈️</div>
                <h3 class="font-semibold text-gray-900">Biman Bangladesh</h3>
                <p class="text-sm text-gray-600">National Airline</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow text-center">
                <div class="text-4xl mb-2">🛫</div>
                <h3 class="font-semibold text-gray-900">US-Bangla Airlines</h3>
                <p class="text-sm text-gray-600">Private Carrier</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow text-center">
                <div class="text-4xl mb-2">✈️</div>
                <h3 class="font-semibold text-gray-900">Novoair</h3>
                <p class="text-sm text-gray-600">Premium Service</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow text-center">
                <div class="text-4xl mb-2">🛬</div>
                <h3 class="font-semibold text-gray-900">Air Astra</h3>
                <p class="text-sm text-gray-600">Budget Friendly</p>
            </div>
        </div>

        <!-- Features -->
        <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-6 max-w-5xl mx-auto">
            <div class="bg-blue-50 p-6 rounded-lg text-center">
                <div class="text-3xl mb-3">🎫</div>
                <h3 class="font-semibold text-gray-900 mb-2">E-Ticket Delivery</h3>
                <p class="text-sm text-gray-600">Instant e-ticket on your email & SMS</p>
            </div>
            <div class="bg-blue-50 p-6 rounded-lg text-center">
                <div class="text-3xl mb-3">💰</div>
                <h3 class="font-semibold text-gray-900 mb-2">Best Fare Guarantee</h3>
                <p class="text-sm text-gray-600">Lowest prices with maximum comfort</p>
            </div>
            <div class="bg-blue-50 p-6 rounded-lg text-center">
                <div class="text-3xl mb-3">🔒</div>
                <h3 class="font-semibold text-gray-900 mb-2">Secure Payment</h3>
                <p class="text-sm text-gray-600">bKash, Nagad, SSLCommerz supported</p>
            </div>
        </div>
    </div>
</section>

<!-- Honeymoon Package Section -->
<section id="honeymoon-package" class="py-16 bg-gradient-to-b from-pink-50 to-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">💑 Honeymoon Package</h2>
            <p class="text-gray-600 text-lg">রোমান্টিক মুহূর্তগুলো করুন স্মরণীয়, বিশেষ ছাড় এবং সুবিধা সহ</p>
        </div>

        <!-- Honeymoon Packages Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto mb-12">
            <!-- Cox's Bazar Honeymoon -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition">
                <img src="https://images.unsplash.com/photo-1559827260-dc66d52bef19?w=800&q=80" 
                     alt="Cox's Bazar Beach" class="w-full h-56 object-cover" loading="lazy">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-xl font-bold text-gray-900">Cox's Bazar Beach Romance</h3>
                        <span class="bg-pink-100 text-pink-700 px-3 py-1 rounded-full text-sm font-semibold">Popular</span>
                    </div>
                    <p class="text-gray-600 text-sm mb-4">3 Days / 2 Nights • 5-Star Resort • Beachfront Villa</p>
                    
                    <div class="space-y-2 mb-4 text-sm text-gray-700">
                        <div class="flex items-center gap-2">
                            <span>✅</span> Private beach access & candlelight dinner
                        </div>
                        <div class="flex items-center gap-2">
                            <span>✅</span> Couple spa session & romantic room decor
                        </div>
                        <div class="flex items-center gap-2">
                            <span>✅</span> Welcome drinks & honeymoon cake
                        </div>
                    </div>

                    <div class="flex items-end justify-between mb-4">
                        <div>
                            <span class="text-gray-500 line-through text-sm">৳45,000</span>
                            <div class="text-2xl font-bold text-pink-600">৳35,999</div>
                            <span class="text-xs text-gray-500">per couple</span>
                        </div>
                        <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs font-semibold">Save 20%</span>
                    </div>

                    <a href="https://wa.me/8801944605000?text=I%20want%20Cox's%20Bazar%20Honeymoon%20Package" target="_blank"
                       class="block w-full bg-pink-600 hover:bg-pink-700 text-white py-3 rounded-lg font-semibold text-center transition">
                        💬 Book Now on WhatsApp
                    </a>
                </div>
            </div>

            <!-- Bandarban Hill Resort -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition">
                <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=800&q=80" 
                     alt="Bandarban Hills" class="w-full h-56 object-cover" loading="lazy">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-xl font-bold text-gray-900">Bandarban Hill Retreat</h3>
                        <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm font-semibold">Adventure</span>
                    </div>
                    <p class="text-gray-600 text-sm mb-4">4 Days / 3 Nights • Hilltop Resort • Valley View</p>
                    
                    <div class="space-y-2 mb-4 text-sm text-gray-700">
                        <div class="flex items-center gap-2">
                            <span>✅</span> Mountain trekking & waterfall visit
                        </div>
                        <div class="flex items-center gap-2">
                            <span>✅</span> Bonfire night & traditional tribal dinner
                        </div>
                        <div class="flex items-center gap-2">
                            <span>✅</span> Photography session & gift hamper
                        </div>
                    </div>

                    <div class="flex items-end justify-between mb-4">
                        <div>
                            <span class="text-gray-500 line-through text-sm">৳38,000</span>
                            <div class="text-2xl font-bold text-pink-600">৳29,999</div>
                            <span class="text-xs text-gray-500">per couple</span>
                        </div>
                        <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs font-semibold">Save 21%</span>
                    </div>

                    <a href="https://wa.me/8801944605000?text=I%20want%20Bandarban%20Hill%20Honeymoon%20Package" target="_blank"
                       class="block w-full bg-pink-600 hover:bg-pink-700 text-white py-3 rounded-lg font-semibold text-center transition">
                        💬 Book Now on WhatsApp
                    </a>
                </div>
            </div>

            <!-- Sajek Valley Paradise -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition">
                <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=800&q=80" 
                     alt="Sajek Valley" class="w-full h-56 object-cover" loading="lazy">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-xl font-bold text-gray-900">Sajek Cloud Paradise</h3>
                        <span class="bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-sm font-semibold">Premium</span>
                    </div>
                    <p class="text-gray-600 text-sm mb-4">3 Days / 2 Nights • Cloud View Resort • Mountain Top</p>
                    
                    <div class="space-y-2 mb-4 text-sm text-gray-700">
                        <div class="flex items-center gap-2">
                            <span>✅</span> Sunrise & sunset viewing points
                        </div>
                        <div class="flex items-center gap-2">
                            <span>✅</span> Private cottage with cloud view
                        </div>
                        <div class="flex items-center gap-2">
                            <span>✅</span> Couple photoshoot & adventure activities
                        </div>
                    </div>

                    <div class="flex items-end justify-between mb-4">
                        <div>
                            <span class="text-gray-500 line-through text-sm">৳42,000</span>
                            <div class="text-2xl font-bold text-pink-600">৳32,999</div>
                            <span class="text-xs text-gray-500">per couple</span>
                        </div>
                        <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs font-semibold">Save 21%</span>
                    </div>

                    <a href="https://wa.me/8801944605000?text=I%20want%20Sajek%20Valley%20Honeymoon%20Package" target="_blank"
                       class="block w-full bg-pink-600 hover:bg-pink-700 text-white py-3 rounded-lg font-semibold text-center transition">
                        💬 Book Now on WhatsApp
                    </a>
                </div>
            </div>
        </div>

        <!-- Honeymoon Add-ons -->
        <div class="max-w-4xl mx-auto bg-gradient-to-r from-pink-100 to-purple-100 rounded-xl p-8">
            <h3 class="text-2xl font-bold text-gray-900 mb-6 text-center">✨ Special Add-ons Available</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white rounded-lg p-5 text-center">
                    <div class="text-3xl mb-2">🍽️</div>
                    <h4 class="font-semibold mb-1">Romantic Dinner</h4>
                    <p class="text-sm text-gray-600 mb-2">Candlelight beachside</p>
                    <p class="font-bold text-pink-600">+৳3,500</p>
                </div>
                <div class="bg-white rounded-lg p-5 text-center">
                    <div class="text-3xl mb-2">📸</div>
                    <h4 class="font-semibold mb-1">Photo Session</h4>
                    <p class="text-sm text-gray-600 mb-2">Professional couple shoot</p>
                    <p class="font-bold text-pink-600">+৳5,000</p>
                </div>
                <div class="bg-white rounded-lg p-5 text-center">
                    <div class="text-3xl mb-2">💐</div>
                    <h4 class="font-semibold mb-1">Flower Decoration</h4>
                    <p class="text-sm text-gray-600 mb-2">Room & bed setup</p>
                    <p class="font-bold text-pink-600">+৳2,000</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Bus Reserve Section -->
<section id="bus-reserve" class="py-16 bg-gradient-to-b from-gray-50 to-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">🚍 Bus Reserve</h2>
            <p class="text-gray-600 text-lg">সিট সিলেক্ট করুন এবং আগাম বুক করুন - নিশ্চিত যাত্রার জন্য</p>
        </div>

        <!-- Search Form -->
        <div class="max-w-4xl mx-auto bg-white rounded-xl shadow-lg p-8 mb-12">
            <form action="/bus/reserve/search" method="GET" class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- From -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">🚏 From</label>
                        <select name="from" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            <option value="">Select Departure</option>
                            <option value="dhaka">Dhaka</option>
                            <option value="chittagong">Chittagong</option>
                            <option value="sylhet">Sylhet</option>
                            <option value="khulna">Khulna</option>
                            <option value="rajshahi">Rajshahi</option>
                            <option value="barisal">Barisal</option>
                            <option value="coxsbazar">Cox's Bazar</option>
                        </select>
                    </div>

                    <!-- To -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">📍 To</label>
                        <select name="to" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            <option value="">Select Destination</option>
                            <option value="dhaka">Dhaka</option>
                            <option value="chittagong">Chittagong</option>
                            <option value="sylhet">Sylhet</option>
                            <option value="khulna">Khulna</option>
                            <option value="rajshahi">Rajshahi</option>
                            <option value="barisal">Barisal</option>
                            <option value="coxsbazar">Cox's Bazar</option>
                        </select>
                    </div>

                    <!-- Journey Date -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">📅 Journey Date</label>
                        <input type="date" name="date" required min="<?= date('Y-m-d') ?>"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>

                    <!-- Bus Type -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">🚌 Bus Type</label>
                        <select name="bus_type" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            <option value="">All Types</option>
                            <option value="ac">AC</option>
                            <option value="non-ac">Non-AC</option>
                            <option value="sleeper">Sleeper</option>
                            <option value="double-decker">Double Decker</option>
                        </select>
                    </div>
                </div>

                <div class="flex gap-4">
                    <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-4 rounded-lg font-semibold text-lg transition shadow-lg">
                        🔍 Search & Reserve
                    </button>
                    <a href="https://wa.me/8801944605000?text=I%20need%20help%20with%20bus%20reservation" target="_blank"
                       class="flex-1 bg-green-600 hover:bg-green-700 text-white py-4 rounded-lg font-semibold text-lg transition shadow-lg text-center">
                        💬 WhatsApp Support
                    </a>
                </div>
            </form>
        </div>

        <!-- Premium Bus Operators -->
        <div class="max-w-6xl mx-auto mb-12">
            <h3 class="text-2xl font-bold text-gray-900 mb-6 text-center">🌟 Premium Bus Services</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="bg-white p-6 rounded-lg shadow-lg text-center hover:shadow-xl transition">
                    <div class="text-4xl mb-3">🚌</div>
                    <h4 class="font-bold text-gray-900 mb-1">Green Line</h4>
                    <p class="text-sm text-gray-600">AC • Wi-Fi • GPS</p>
                    <div class="mt-3 text-yellow-500">★★★★★</div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-lg text-center hover:shadow-xl transition">
                    <div class="text-4xl mb-3">🚍</div>
                    <h4 class="font-bold text-gray-900 mb-1">Shohag Paribahan</h4>
                    <p class="text-sm text-gray-600">Sleeper • Comfortable</p>
                    <div class="mt-3 text-yellow-500">★★★★☆</div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-lg text-center hover:shadow-xl transition">
                    <div class="text-4xl mb-3">🚌</div>
                    <h4 class="font-bold text-gray-900 mb-1">Hanif Enterprise</h4>
                    <p class="text-sm text-gray-600">AC • Double Decker</p>
                    <div class="mt-3 text-yellow-500">★★★★☆</div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-lg text-center hover:shadow-xl transition">
                    <div class="text-4xl mb-3">🚍</div>
                    <h4 class="font-bold text-gray-900 mb-1">Ena Transport</h4>
                    <p class="text-sm text-gray-600">Premium • Modern</p>
                    <div class="mt-3 text-yellow-500">★★★★★</div>
                </div>
            </div>
        </div>

        <!-- Features -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 max-w-6xl mx-auto">
            <div class="bg-blue-50 p-6 rounded-lg text-center">
                <div class="text-3xl mb-3">💺</div>
                <h4 class="font-semibold text-gray-900 mb-2">Seat Selection</h4>
                <p class="text-sm text-gray-600">Choose your preferred seat</p>
            </div>
            <div class="bg-blue-50 p-6 rounded-lg text-center">
                <div class="text-3xl mb-3">📱</div>
                <h4 class="font-semibold text-gray-900 mb-2">E-Ticket</h4>
                <p class="text-sm text-gray-600">QR code based ticket</p>
            </div>
            <div class="bg-blue-50 p-6 rounded-lg text-center">
                <div class="text-3xl mb-3">🔄</div>
                <h4 class="font-semibold text-gray-900 mb-2">Easy Cancellation</h4>
                <p class="text-sm text-gray-600">Flexible refund policy</p>
            </div>
            <div class="bg-blue-50 p-6 rounded-lg text-center">
                <div class="text-3xl mb-3">📞</div>
                <h4 class="font-semibold text-gray-900 mb-2">24/7 Support</h4>
                <p class="text-sm text-gray-600">Always here to help</p>
            </div>
        </div>
    </div>
</section>

<!-- Visa Service Section -->
<section id="visa-service" class="py-16 bg-gradient-to-b from-indigo-50 to-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">🛂 Tourist Visa Service</h2>
            <p class="text-gray-600 text-lg">ভিসা প্রসেসিং সহজ করুন - দ্রুত এবং নির্ভরযোগ্য সেবা</p>
        </div>

        <!-- Popular Destinations -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto mb-12">
            <!-- India Visa -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition">
                <div class="bg-gradient-to-r from-orange-500 to-green-500 p-6 text-white text-center">
                    <div class="text-5xl mb-2">🇮🇳</div>
                    <h3 class="text-2xl font-bold">India Tourist Visa</h3>
                </div>
                <div class="p-6">
                    <div class="mb-4 space-y-2">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Processing Time:</span>
                            <span class="font-semibold">5-7 Days</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Validity:</span>
                            <span class="font-semibold">6 Months - 1 Year</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Service Fee:</span>
                            <span class="font-bold text-indigo-600">৳8,500</span>
                        </div>
                    </div>

                    <div class="mb-4 text-sm">
                        <p class="font-semibold mb-2">📋 Required Documents:</p>
                        <ul class="space-y-1 text-gray-600">
                            <li>✓ Valid passport (6 months validity)</li>
                            <li>✓ 2 passport size photos</li>
                            <li>✓ Bank statement (last 6 months)</li>
                            <li>✓ Hotel booking confirmation</li>
                        </ul>
                    </div>

                    <a href="https://wa.me/8801944605000?text=I%20need%20India%20Tourist%20Visa%20service" target="_blank"
                       class="block w-full bg-indigo-600 hover:bg-indigo-700 text-white py-3 rounded-lg font-semibold text-center transition">
                        💬 Apply Now
                    </a>
                </div>
            </div>

            <!-- Thailand Visa -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition">
                <div class="bg-gradient-to-r from-red-500 to-blue-500 p-6 text-white text-center">
                    <div class="text-5xl mb-2">🇹🇭</div>
                    <h3 class="text-2xl font-bold">Thailand Tourist Visa</h3>
                </div>
                <div class="p-6">
                    <div class="mb-4 space-y-2">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Processing Time:</span>
                            <span class="font-semibold">3-5 Days</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Validity:</span>
                            <span class="font-semibold">3 Months (60 days stay)</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Service Fee:</span>
                            <span class="font-bold text-indigo-600">৳12,000</span>
                        </div>
                    </div>

                    <div class="mb-4 text-sm">
                        <p class="font-semibold mb-2">📋 Required Documents:</p>
                        <ul class="space-y-1 text-gray-600">
                            <li>✓ Original passport</li>
                            <li>✓ Flight itinerary</li>
                            <li>✓ Hotel reservation</li>
                            <li>✓ Financial proof (৳50,000+)</li>
                        </ul>
                    </div>

                    <a href="https://wa.me/8801944605000?text=I%20need%20Thailand%20Tourist%20Visa%20service" target="_blank"
                       class="block w-full bg-indigo-600 hover:bg-indigo-700 text-white py-3 rounded-lg font-semibold text-center transition">
                        💬 Apply Now
                    </a>
                </div>
            </div>

            <!-- Malaysia Visa -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition">
                <div class="bg-gradient-to-r from-blue-700 to-red-600 p-6 text-white text-center">
                    <div class="text-5xl mb-2">🇲🇾</div>
                    <h3 class="text-2xl font-bold">Malaysia Tourist Visa</h3>
                </div>
                <div class="p-6">
                    <div class="mb-4 space-y-2">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Processing Time:</span>
                            <span class="font-semibold">7-10 Days</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Validity:</span>
                            <span class="font-semibold">3 Months (30 days stay)</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Service Fee:</span>
                            <span class="font-bold text-indigo-600">৳10,500</span>
                        </div>
                    </div>

                    <div class="mb-4 text-sm">
                        <p class="font-semibold mb-2">📋 Required Documents:</p>
                        <ul class="space-y-1 text-gray-600">
                            <li>✓ Passport (minimum 6 months)</li>
                            <li>✓ Confirmed flight tickets</li>
                            <li>✓ Accommodation proof</li>
                            <li>✓ Bank statement</li>
                        </ul>
                    </div>

                    <a href="https://wa.me/8801944605000?text=I%20need%20Malaysia%20Tourist%20Visa%20service" target="_blank"
                       class="block w-full bg-indigo-600 hover:bg-indigo-700 text-white py-3 rounded-lg font-semibold text-center transition">
                        💬 Apply Now
                    </a>
                </div>
            </div>
        </div>

        <!-- Visa Process Steps -->
        <div class="max-w-5xl mx-auto bg-white rounded-xl shadow-lg p-8">
            <h3 class="text-2xl font-bold text-gray-900 mb-8 text-center">📝 Visa Application Process</h3>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="text-center">
                    <div class="w-16 h-16 bg-indigo-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl font-bold text-indigo-600">1</span>
                    </div>
                    <h4 class="font-semibold mb-2">Submit Documents</h4>
                    <p class="text-sm text-gray-600">Send required papers via WhatsApp or email</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-indigo-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl font-bold text-indigo-600">2</span>
                    </div>
                    <h4 class="font-semibold mb-2">Verification</h4>
                    <p class="text-sm text-gray-600">We verify and prepare your application</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-indigo-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl font-bold text-indigo-600">3</span>
                    </div>
                    <h4 class="font-semibold mb-2">Embassy Submission</h4>
                    <p class="text-sm text-gray-600">We submit to embassy on your behalf</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-indigo-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl font-bold text-indigo-600">4</span>
                    </div>
                    <h4 class="font-semibold mb-2">Visa Delivery</h4>
                    <p class="text-sm text-gray-600">Receive your passport with visa stamp</p>
                </div>
            </div>
        </div>

        <!-- Track Visa Status -->
        <div class="max-w-2xl mx-auto mt-12 bg-gradient-to-r from-indigo-100 to-purple-100 rounded-xl p-8 text-center">
            <h3 class="text-xl font-bold text-gray-900 mb-4">🔍 Track Your Visa Application Status</h3>
            <p class="text-gray-600 mb-6">Enter your application ID to check current status</p>
            <div class="flex gap-4">
                <input type="text" placeholder="Enter Application ID (e.g., VISA2024001)" 
                       class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-3 rounded-lg font-semibold transition">
                    Track
                </button>
            </div>
        </div>
    </div>
</section>

<!-- Umrah & Hajj Section -->
<section id="umrah-hajj" class="py-16 bg-gradient-to-b from-green-50 to-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">🕋 Umrah & Hajj Packages</h2>
            <p class="text-gray-600 text-lg">পবিত্র হজ্জ ও উমরাহ পালন করুন নিরাপদ এবং আরামদায়ক সেবার সাথে</p>
        </div>

        <!-- Package Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-6xl mx-auto mb-12">
            <!-- Umrah Package -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition">
                <div class="bg-gradient-to-r from-green-600 to-emerald-600 p-8 text-white text-center">
                    <div class="text-6xl mb-3">🕋</div>
                    <h3 class="text-3xl font-bold mb-2">Umrah Package</h3>
                    <p class="text-green-100">12 Days / 11 Nights</p>
                </div>
                <div class="p-8">
                    <div class="mb-6">
                        <h4 class="font-bold text-lg mb-3">✅ Package Includes:</h4>
                        <ul class="space-y-2 text-gray-700">
                            <li class="flex items-start gap-2">
                                <span class="text-green-600 font-bold">✓</span>
                                <span>Return Air Ticket (Dhaka - Jeddah - Dhaka)</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-green-600 font-bold">✓</span>
                                <span>Visa processing & insurance</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-green-600 font-bold">✓</span>
                                <span>5-star hotel accommodation in Makkah (5 nights)</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-green-600 font-bold">✓</span>
                                <span>5-star hotel accommodation in Madinah (5 nights)</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-green-600 font-bold">✓</span>
                                <span>Breakfast, Lunch & Dinner (Buffet)</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-green-600 font-bold">✓</span>
                                <span>Airport transfers & local transport</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-green-600 font-bold">✓</span>
                                <span>Ziyarat tours (historical Islamic sites)</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-green-600 font-bold">✓</span>
                                <span>Experienced tour guide & group leader</span>
                            </li>
                        </ul>
                    </div>

                    <div class="border-t pt-4 mb-6">
                        <div class="flex justify-between items-center">
                            <div>
                                <span class="text-gray-500 line-through">৳2,50,000</span>
                                <div class="text-3xl font-bold text-green-600">৳2,15,000</div>
                                <span class="text-sm text-gray-600">Per Person (Twin Sharing)</span>
                            </div>
                            <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm font-bold">Save ৳35K</span>
                        </div>
                    </div>

                    <div class="mb-4 bg-green-50 p-4 rounded-lg">
                        <p class="text-sm text-gray-700"><strong>💳 Installment Available:</strong> 3 easy installments (৳71,667 x 3 months)</p>
                    </div>

                    <a href="https://wa.me/8801944605000?text=I%20want%20to%20book%20Umrah%20Package" target="_blank"
                       class="block w-full bg-green-600 hover:bg-green-700 text-white py-4 rounded-lg font-bold text-lg text-center transition shadow-lg">
                        💬 Book Now on WhatsApp
                    </a>
                </div>
            </div>

            <!-- Hajj Package -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition border-2 border-green-600">
                <div class="bg-gradient-to-r from-emerald-700 to-green-800 p-8 text-white text-center relative">
                    <span class="absolute top-4 right-4 bg-yellow-400 text-green-900 px-3 py-1 rounded-full text-xs font-bold">PREMIUM</span>
                    <div class="text-6xl mb-3">🕌</div>
                    <h3 class="text-3xl font-bold mb-2">Hajj Package</h3>
                    <p class="text-green-100">35 Days / 34 Nights</p>
                </div>
                <div class="p-8">
                    <div class="mb-6">
                        <h4 class="font-bold text-lg mb-3">✅ Package Includes:</h4>
                        <ul class="space-y-2 text-gray-700">
                            <li class="flex items-start gap-2">
                                <span class="text-green-600 font-bold">✓</span>
                                <span>Return Air Ticket (Dhaka - Jeddah/Madinah - Dhaka)</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-green-600 font-bold">✓</span>
                                <span>Hajj visa processing & medical check-up</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-green-600 font-bold">✓</span>
                                <span>5-star hotel near Haram in Makkah (20 nights)</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-green-600 font-bold">✓</span>
                                <span>5-star hotel near Masjid Nabawi in Madinah (10 nights)</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-green-600 font-bold">✓</span>
                                <span>Luxury tent accommodation in Mina (5 days)</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-green-600 font-bold">✓</span>
                                <span>All meals (Breakfast, Lunch, Dinner - Buffet style)</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-green-600 font-bold">✓</span>
                                <span>AC transport for all Hajj rituals (Arafat, Muzdalifah, Mina)</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-green-600 font-bold">✓</span>
                                <span>Qurbani arrangement on Eid day</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-green-600 font-bold">✓</span>
                                <span>Complete Ziyarat tours with expert guide</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-green-600 font-bold">✓</span>
                                <span>24/7 Bangladeshi group leader support</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-green-600 font-bold">✓</span>
                                <span>Ihram, bag, Hajj guidebook & accessories</span>
                            </li>
                        </ul>
                    </div>

                    <div class="border-t pt-4 mb-6">
                        <div class="flex justify-between items-center">
                            <div>
                                <span class="text-gray-500 line-through">৳6,50,000</span>
                                <div class="text-3xl font-bold text-green-600">৳5,75,000</div>
                                <span class="text-sm text-gray-600">Per Person (Twin Sharing)</span>
                            </div>
                            <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm font-bold">Save ৳75K</span>
                        </div>
                    </div>

                    <div class="mb-4 bg-green-50 p-4 rounded-lg">
                        <p class="text-sm text-gray-700"><strong>💳 Flexible Payment:</strong> 6 monthly installments (৳95,833 x 6 months)</p>
                    </div>

                    <a href="https://wa.me/8801944605000?text=I%20want%20to%20book%20Hajj%20Package%202025" target="_blank"
                       class="block w-full bg-green-600 hover:bg-green-700 text-white py-4 rounded-lg font-bold text-lg text-center transition shadow-lg">
                        💬 Book Hajj 2025 Now
                    </a>
                </div>
            </div>
        </div>

        <!-- Why Choose Us -->
        <div class="max-w-6xl mx-auto bg-gradient-to-r from-green-100 to-emerald-100 rounded-xl p-8 mb-12">
            <h3 class="text-2xl font-bold text-gray-900 mb-6 text-center">🌟 Why Choose Travely for Hajj & Umrah?</h3>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="bg-white rounded-lg p-5 text-center">
                    <div class="text-4xl mb-3">🏅</div>
                    <h4 class="font-bold mb-2">15+ Years Experience</h4>
                    <p class="text-sm text-gray-600">Trusted by 5000+ pilgrims</p>
                </div>
                <div class="bg-white rounded-lg p-5 text-center">
                    <div class="text-4xl mb-3">✅</div>
                    <h4 class="font-bold mb-2">Govt. Approved</h4>
                    <p class="text-sm text-gray-600">Licensed by Ministry of Religious Affairs</p>
                </div>
                <div class="bg-white rounded-lg p-5 text-center">
                    <div class="text-4xl mb-3">👨‍🏫</div>
                    <h4 class="font-bold mb-2">Expert Guidance</h4>
                    <p class="text-sm text-gray-600">Experienced Bangladeshi scholars & guides</p>
                </div>
                <div class="bg-white rounded-lg p-5 text-center">
                    <div class="text-4xl mb-3">🤝</div>
                    <h4 class="font-bold mb-2">24/7 Support</h4>
                    <p class="text-sm text-gray-600">Always available for assistance</p>
                </div>
            </div>
        </div>

        <!-- Important Notice -->
        <div class="max-w-4xl mx-auto bg-yellow-50 border-l-4 border-yellow-500 p-6 rounded-lg">
            <h4 class="font-bold text-gray-900 mb-2">📢 Important Information:</h4>
            <ul class="space-y-2 text-sm text-gray-700">
                <li>• Hajj 2025 registration is now open - Limited seats available</li>
                <li>• All packages are subject to Saudi Arabia government regulations</li>
                <li>• Medical fitness certificate required (provided by us)</li>
                <li>• Minimum 6 months passport validity required from travel date</li>
                <li>• Pre-booking training sessions will be arranged before departure</li>
                <li>• Group departure from Dhaka - Exact dates will be confirmed 2 months before Hajj</li>
            </ul>
        </div>
    </div>
</section>
