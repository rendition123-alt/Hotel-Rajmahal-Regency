<?php include 'includes/header.php'; ?>
<main class="max-w-7xl mx-auto px-4 py-8 space-y-14">
    <section class="bg-blue-950 text-white rounded-xl p-10 md:p-14 flex flex-col md:flex-row justify-between items-center gap-6">
        <div>
            <p class="uppercase tracking-widest text-xs text-amber-300 mb-2">Best Banquets and Rooms in NIT Faridabad</p>
            <h1 class="text-3xl md:text-5xl font-bold">Hotel Rajmahal Regency</h1>
            <p class="mt-3 text-slate-200 max-w-xl">Deluxe &amp; Suite stays, grand wedding &amp; corporate banquet halls (Platinum, Diamond, Crystal, Pearl, Conference), and GTC Cafe.</p>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="contact.php#booking" class="bg-amber-400 text-blue-950 font-semibold px-5 py-2.5 rounded">Request Banquet Quote</a>
                <a href="rooms.php" class="border border-white text-white px-5 py-2.5 rounded">Explore Rooms</a>
            </div>
        </div>
    </section>

    <section>
        <h2 class="text-2xl font-bold text-blue-950 mb-4">Hotel Gallery (Serial View)</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <?php
            $galleryFiles = glob("assets/images/gallery-serial/*.{jpg,jpeg,png,webp}", GLOB_BRACE);
            sort($galleryFiles);
            if ($galleryFiles):
                foreach ($galleryFiles as $img): ?>
                    <div class="overflow-hidden rounded-lg shadow bg-white">
                        <img src="<?= htmlspecialchars($img) ?>" alt="Hotel Rajmahal Regency" class="gallery-img w-full h-48 object-cover">
                    </div>
                <?php endforeach;
            else: ?>
                <div class="col-span-full bg-white p-6 rounded-lg border text-sm text-slate-500">
                    Add your hotel photos to <code>assets/images/gallery-serial/</code> named <code>01.jpg</code>, <code>02.jpg</code>, <code>03.jpg</code>, etc. They will automatically appear here in serial order.
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section>
        <h2 class="text-2xl font-bold text-blue-950 mb-4">Explore by Category</h2>
        <div class="grid md:grid-cols-3 gap-6">
            <a href="rooms.php" class="bg-white rounded-xl shadow hover:shadow-md overflow-hidden block">
                <div class="h-44 bg-slate-200 flex items-center justify-center text-slate-500 text-sm">Rooms Gallery</div>
                <div class="p-5">
                    <h3 class="font-bold text-lg text-blue-950">Rooms &amp; Suites</h3>
                    <p class="text-sm text-slate-600 mt-1">16 Deluxe Rooms &amp; 2 Suite Rooms with optional breakfast.</p>
                </div>
            </a>
            <a href="banquets.php" class="bg-white rounded-xl shadow hover:shadow-md overflow-hidden block">
                <div class="h-44 bg-slate-200 flex items-center justify-center text-slate-500 text-sm">Banquets Gallery</div>
                <div class="p-5">
                    <h3 class="font-bold text-lg text-blue-950">Banquet Halls</h3>
                    <p class="text-sm text-slate-600 mt-1">Platinum, Diamond, Crystal, Pearl Halls &amp; Conference.</p>
                </div>
            </a>
            <a href="cafe.php" class="bg-white rounded-xl shadow hover:shadow-md overflow-hidden block">
                <div class="h-44 bg-slate-200 flex items-center justify-center text-slate-500 text-sm">GTC Cafe Gallery</div>
                <div class="p-5">
                    <h3 class="font-bold text-lg text-blue-950">GTC Cafe</h3>
                    <p class="text-sm text-slate-600 mt-1">All-day dining, snacks, and private gatherings.</p>
                </div>
            </a>
        </div>
    </section>
</main>
<?php include 'includes/footer.php'; ?>
