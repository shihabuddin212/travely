<?php $page_title = 'Login'; ?>

<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="max-w-md mx-auto bg-white rounded-lg shadow-md p-8">
            <h1 class="text-3xl font-bold text-center mb-8 text-gray-900">Login to Your Account</h1>
            
            <?php if (isset($error)): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="/login">
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Email</label>
                    <input type="email" name="email" required
                           class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500 text-gray-900"
                           placeholder="your@email.com">
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 font-medium mb-2">Password</label>
                    <input type="password" name="password" required
                           class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500 text-gray-900"
                           placeholder="••••••••">
                </div>

                <button type="submit" 
                        class="w-full bg-blue-600 text-white py-3 rounded-lg font-medium hover:bg-blue-700 transition">
                    Login
                </button>
            </form>

            <p class="text-center mt-6 text-gray-600">
                Don't have an account? 
                <a href="/register" class="text-blue-600 font-medium hover:underline">Register here</a>
            </p>
        </div>
    </div>
</section>
