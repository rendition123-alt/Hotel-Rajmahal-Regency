<?php include 'includes/header.php'; ?>
<main class="max-w-7xl mx-auto px-4 py-10">
    <h1 class="text-3xl font-bold text-blue-950 mb-6">Banquet Halls &amp; Conference</h1>
    <div class="grid md:grid-cols-3 gap-6">
        <?php foreach (['Platinum Hall', 'Diamond Hall', 'Crystal Hall', 'Pearl Hall', 'GTC Cafe', 'Conference Hall'] as $hall): ?>
            <div class="bg-white p-6 rounded-xl shadow">
                <h2 class="text-lg font-bold text-blue-950"><?= $hall ?></h2>
                <p class="text-sm text-slate-600 mt-2">Custom menus, DJ, Decor, Sound, and Valet services available.</p>
                <a href="contact.php#booking" class="inline-block mt-4 text-blue-900 font-semibold text-sm underline">Request Quote</a>
            </div>
        <?php endforeach; ?>
    </div>
</main>
<?php include 'includes/footer.php'; ?>
