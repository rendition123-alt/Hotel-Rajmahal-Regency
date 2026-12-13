<?php include 'includes/header.php'; ?>
<main class="max-w-7xl mx-auto px-4 py-10 grid md:grid-cols-2 gap-8">
    <section id="booking" class="bg-white p-6 rounded-xl shadow">
        <h2 class="text-2xl font-bold text-blue-950 mb-4">Booking Enquiry</h2>
        <form action="send_enquiry.php" method="POST" class="space-y-3">
            <input type="hidden" name="enquiry_type" value="booking">
            <input type="text" name="name" placeholder="Full Name" required class="w-full border p-2 rounded">
            <input type="text" name="phone" placeholder="Phone Number" required class="w-full border p-2 rounded">
            <input type="email" name="email" placeholder="Email Address" class="w-full border p-2 rounded">
            <input type="date" name="event_date" class="w-full border p-2 rounded">
            <select name="venue_or_room" class="w-full border p-2 rounded">
                <option value="Platinum Hall">Platinum Hall</option>
                <option value="Diamond Hall">Diamond Hall</option>
                <option value="Crystal Hall">Crystal Hall</option>
                <option value="Pearl Hall">Pearl Hall</option>
                <option value="GTC Cafe">GTC Cafe</option>
                <option value="Conference">Conference</option>
                <option value="Deluxe / Suite Rooms">Deluxe / Suite Rooms</option>
            </select>
            <input type="text" name="pax_or_rooms" placeholder="Expected Pax or No. of Rooms" class="w-full border p-2 rounded">
            <textarea name="message" placeholder="Additional requirements..." class="w-full border p-2 rounded"></textarea>
            <button type="submit" class="bg-blue-950 text-white px-5 py-2 rounded font-semibold">Submit Booking Enquiry</button>
        </form>
    </section>

    <section class="bg-white p-6 rounded-xl shadow">
        <h2 class="text-2xl font-bold text-blue-950 mb-4">General Hotel Enquiry</h2>
        <form action="send_enquiry.php" method="POST" class="space-y-3">
            <input type="hidden" name="enquiry_type" value="general">
            <input type="text" name="name" placeholder="Full Name" required class="w-full border p-2 rounded">
            <input type="text" name="phone" placeholder="Phone Number" required class="w-full border p-2 rounded">
            <input type="email" name="email" placeholder="Email Address" class="w-full border p-2 rounded">
            <input type="text" name="subject" placeholder="Subject" class="w-full border p-2 rounded">
            <textarea name="message" placeholder="Your message..." required class="w-full border p-2 rounded"></textarea>
            <button type="submit" class="bg-amber-500 text-blue-950 px-5 py-2 rounded font-semibold">Send Message</button>
        </form>
    </section>
</main>
<?php include 'includes/footer.php'; ?>
