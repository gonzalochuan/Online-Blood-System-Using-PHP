<?php
// Public landing page (no auth required)
$config = require __DIR__ . '/../config/config.php';
$base = $config['app']['base_url'];
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Online Blood Donation System</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    .glass { backdrop-filter: blur(10px); background: rgba(255,255,255,0.7); }
  </style>
</head>
<body class="bg-white text-gray-800">
  <!-- Navbar -->
  <header class="sticky top-0 z-30 bg-white/80 backdrop-blur border-b">
    <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
      <div class="flex items-center gap-2">
        <div class="w-8 h-8 rounded-full bg-red-700"></div>
        <span class="font-semibold text-lg">Blood Donation</span>
      </div>
      <nav class="hidden md:flex items-center gap-6">
        <a href="#about" class="hover:text-red-700">About</a>
        <a href="#how" class="hover:text-red-700">How it works</a>
        <a href="#impact" class="hover:text-red-700">Impact</a>
        <a href="#contact" class="hover:text-red-700">Contact</a>
      </nav>
      <div class="flex items-center gap-2">
        <a href="<?= $base ?>/index.php" class="px-4 py-2 text-red-700 border border-red-700 rounded hover:bg-red-50">Login</a>
        <a href="<?= $base ?>/index.php" class="px-4 py-2 bg-red-700 text-white rounded hover:bg-red-800">Donate Now</a>
      </div>
    </div>
  </header>

  <!-- Hero -->
  <section class="relative overflow-hidden">
    <img src="https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?q=80&w=1600&auto=format&fit=crop" alt="Donate blood" class="absolute inset-0 w-full h-full object-cover opacity-70">
    <div class="relative max-w-7xl mx-auto px-4 py-24 md:py-32">
      <div class="max-w-2xl glass rounded-xl p-8">
        <p class="uppercase tracking-widest text-xs text-red-700 mb-3">Be the change. Donate today.</p>
        <h1 class="text-4xl md:text-6xl font-bold leading-tight text-gray-900">Bringing Hope to Those in Need</h1>
        <p class="mt-4 text-gray-700 text-lg">A single donation can save up to three lives. Join our community of life-savers and make a difference now.</p>
        <div class="mt-6 flex flex-wrap gap-3">
          <a href="<?= $base ?>/index.php" class="px-5 py-3 bg-red-700 text-white rounded-lg hover:bg-red-800">Donate Now</a>
          <a href="#how" class="px-5 py-3 border border-gray-300 rounded-lg hover:border-red-700 hover:text-red-700">How it works</a>
        </div>
        <div class="mt-6 flex items-center gap-3">
          <img class="w-9 h-9 rounded-full" src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?q=80&w=200&auto=format&fit=crop" alt="donor"/>
          <div class="text-sm text-gray-700">“Your kindness changes lives. One donation, one act of love at a time.”</div>
        </div>
      </div>
    </div>
  </section>

  <!-- Stats -->
  <section id="impact" class="bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 py-16 grid grid-cols-1 md:grid-cols-3 gap-6">
      <div class="bg-white p-6 rounded-xl shadow-sm border">
        <div class="text-3xl font-bold text-red-700">3x</div>
        <div class="text-gray-600">Lives impacted per donation</div>
      </div>
      <div class="bg-white p-6 rounded-xl shadow-sm border">
        <div class="text-3xl font-bold text-red-700">24/7</div>
        <div class="text-gray-600">Hospitals supported</div>
      </div>
      <div class="bg-white p-6 rounded-xl shadow-sm border">
        <div class="text-3xl font-bold text-red-700">100%</div>
        <div class="text-gray-600">Safe & traceable process</div>
      </div>
    </div>
  </section>

  <!-- How it works -->
  <section id="how" class="bg-white">
    <div class="max-w-7xl mx-auto px-4 py-16">
      <h2 class="text-2xl md:text-3xl font-bold mb-8">How it works</h2>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="p-6 border rounded-xl">
          <div class="w-10 h-10 rounded-full bg-red-700 text-white flex items-center justify-center font-semibold">1</div>
          <h3 class="mt-4 font-semibold">Create an account</h3>
          <p class="text-gray-600">Sign in to book an appointment and track your donations.</p>
        </div>
        <div class="p-6 border rounded-xl">
          <div class="w-10 h-10 rounded-full bg-red-700 text-white flex items-center justify-center font-semibold">2</div>
          <h3 class="mt-4 font-semibold">Donate safely</h3>
          <p class="text-gray-600">Complete quick screening and donate at a nearby center.</p>
        </div>
        <div class="p-6 border rounded-xl">
          <div class="w-10 h-10 rounded-full bg-red-700 text-white flex items-center justify-center font-semibold">3</div>
          <h3 class="mt-4 font-semibold">See your impact</h3>
          <p class="text-gray-600">We update inventory and track how your blood helps patients.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Callout -->
  <section class="bg-red-700 text-white">
    <div class="max-w-7xl mx-auto px-4 py-12 flex flex-col md:flex-row items-center justify-between gap-4">
      <div>
        <h3 class="text-2xl font-semibold">Ready to save a life?</h3>
        <p class="opacity-90">Book an appointment and donate in under 30 minutes.</p>
      </div>
      <a href="<?= $base ?>/index.php" class="px-6 py-3 bg-white text-red-700 rounded-lg font-semibold hover:bg-red-50">Get Started</a>
    </div>
  </section>

  <!-- Footer -->
  <footer id="contact" class="bg-gray-900 text-gray-300">
    <div class="max-w-7xl mx-auto px-4 py-10 grid grid-cols-1 md:grid-cols-4 gap-8">
      <div>
        <div class="flex items-center gap-2 mb-3">
          <div class="w-8 h-8 rounded-full bg-red-600"></div>
          <span class="font-semibold">Blood Donation</span>
        </div>
        <p class="text-sm">A modern platform to manage donations, inventory, and recipients with transparency and speed.</p>
      </div>
      <div>
        <h4 class="font-semibold mb-3">Links</h4>
        <ul class="space-y-2 text-sm">
          <li><a class="hover:text-white" href="#about">About</a></li>
          <li><a class="hover:text-white" href="#how">How it works</a></li>
          <li><a class="hover:text-white" href="#impact">Impact</a></li>
        </ul>
      </div>
      <div>
        <h4 class="font-semibold mb-3">Contact</h4>
        <p class="text-sm">Email: support@example.com</p>
        <p class="text-sm">Phone: +63 900 000 0000</p>
      </div>
      <div>
        <h4 class="font-semibold mb-3">Admin</h4>
        <a href="<?= $base ?>/index.php" class="text-sm hover:text-white">Login</a>
      </div>
    </div>
    <div class="border-t border-gray-700 text-center py-4 text-xs">© <?= date('Y') ?> Online Blood Donation System</div>
  </footer>
</body>
</html>
