<?php include __DIR__ . '/../includes/header.php'; ?>
<section class="section" id="error">
  <div class="container narrow reveal">
    <div class="flex flex-col items-center justify-center min-h-[60vh] text-center">
      <!-- Animated Icon -->
      <div class="w-20 h-20 mb-6">
        <svg class="animate-bounce text-red-500 w-full h-full" xmlns="http://www.w3.org/2000/svg" fill="none"
          viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
      </div>

      <!-- Error Message -->
      <h2 class="text-3xl font-bold text-red-600 mb-4">Oops! Something went wrong</h2>
      <p class="text-lg text-gray-600 mb-6">
        We couldn’t process your request right now. Please try again later or contact support.
      </p>

      <!-- Action Buttons -->
      <div class="flex gap-4">
        <a href="index.php#contact"
          class="px-6 py-3 bg-red-600 hover:bg-red-700 text-white rounded-2xl shadow-lg transition">
          Try Again
        </a>
        <a href="index.php"
          class="px-6 py-3 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded-2xl shadow-lg transition">
          Go Home
        </a>
      </div>
    </div>
  </div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
