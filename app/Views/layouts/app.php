<!doctype html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e(($title ?? 'PrimeWear') . ' | PrimeWear') ?></title>
  <meta name="description" content="PrimeWear luxury fashion, premium clothing, secure checkout, and curated street-luxe collections.">
  <meta property="og:title" content="<?= e($title ?? 'PrimeWear') ?>"><meta property="og:type" content="website"><meta property="og:url" content="<?= e(url($_SERVER['REQUEST_URI'] ?? '/')) ?>">
  <script src="https://cdn.tailwindcss.com"></script><script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <link rel="manifest" href="/manifest.json"><link rel="stylesheet" href="/assets/css/app.css">
  <script>tailwind.config={theme:{extend:{colors:{brand:'#960010'},fontFamily:{display:['Inter','ui-sans-serif']}}}}</script>
</head>
<body class="bg-white text-neutral-950 antialiased dark:bg-neutral-950 dark:text-white" x-data="{dark:false,nav:false}" :class="dark && 'dark'">
<header class="sticky top-0 z-50 border-b border-neutral-200/70 bg-white/90 backdrop-blur dark:border-white/10 dark:bg-neutral-950/90">
  <nav class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4"><a href="/" class="text-2xl font-black tracking-tight">Prime<span class="text-brand">Wear</span></a>
  <button class="lg:hidden" @click="nav=!nav">☰</button><div class="hidden gap-8 lg:flex"><a href="/shop">Shop</a><a href="/category/women">Women</a><a href="/category/men">Men</a><a href="/about">About</a><a href="/contact">Contact</a></div>
  <div class="hidden items-center gap-3 lg:flex"><button @click="dark=!dark" class="rounded-full border px-3 py-2">Dark</button><a href="/wishlist">♡</a><a href="/cart" class="rounded-full bg-brand px-5 py-2 text-white">Cart</a></div></nav>
  <div x-show="nav" class="space-y-3 px-4 pb-4 lg:hidden"><a class="block" href="/shop">Shop</a><a class="block" href="/cart">Cart</a><a class="block" href="/login">Login</a></div>
</header>
<main><?= $content ?></main>
<footer class="mt-20 bg-neutral-950 text-white"><div class="mx-auto grid max-w-7xl gap-8 px-4 py-12 md:grid-cols-4"><div><h3 class="text-2xl font-black">Prime<span class="text-brand">Wear</span></h3><p class="mt-3 text-neutral-400">Luxury daily essentials designed for speed, comfort, and confidence.</p></div><div><h4 class="font-bold">Company</h4><a class="block text-neutral-400" href="/about">About</a><a class="block text-neutral-400" href="/faq">FAQ</a></div><div><h4 class="font-bold">Legal</h4><a class="block text-neutral-400" href="/privacy-policy">Privacy</a><a class="block text-neutral-400" href="/terms">Terms</a></div><form><h4 class="font-bold">Newsletter</h4><input class="mt-3 w-full rounded-xl px-4 py-3 text-black" placeholder="Email"><button class="mt-3 rounded-xl bg-brand px-5 py-3">Subscribe</button></form></div></footer>
<nav class="fixed bottom-0 left-0 right-0 z-50 grid grid-cols-4 border-t bg-white py-2 text-center text-xs lg:hidden"><a href="/">Home</a><a href="/shop">Shop</a><a href="/wishlist">Wish</a><a href="/cart">Cart</a></nav>
<script src="/assets/js/app.js" defer></script>
</body></html>
