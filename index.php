<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>The Blaq Falconz | Official Music Store</title>
</head>
<body class="bg-gray-900 text-white font-sans">

    <nav class="p-6 flex justify-between items-center bg-black bg-opacity-50 sticky top-0 z-50 backdrop-blur-md">
        <h1 class="text-2xl font-black tracking-tighter text-orange-500 italic">BLAQ FALCONZ</h1>
        <div class="space-x-6 hidden md:flex">
            <a href="#" class="hover:text-orange-500 transition">Music</a>
            <a href="#" class="hover:text-orange-500 transition">About</a>
            <a href="login.php" class="bg-orange-600 px-4 py-2 rounded-full text-sm font-bold">Admin</a>
        </div>
    </nav>

    <header class="relative h-[70vh] flex items-center justify-center overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-gray-900/60 to-transparent z-10"></div>
        <img src="https://images.unsplash.com/photo-1470225620780-dba8ba36b745?auto=format&fit=crop&w=1600&q=80" 
             class="absolute inset-0 w-full h-full object-cover opacity-40" alt="Music Background">
        
        <div class="relative z-20 text-center px-4">
            <span class="text-orange-500 font-bold tracking-widest uppercase text-sm">New Release</span>
            <h2 class="text-6xl md:text-8xl font-black mt-2 mb-6 tracking-tighter uppercase">ZANZIBAR Audio & Video</h2>
            <div class="flex flex-col md:flex-row gap-4 justify-center">
                <button onclick="openPay('Zanzibar', '2500')" 
                        class="bg-orange-600 hover:bg-orange-700 text-white px-8 py-4 rounded-full font-black text-lg transition transform hover:scale-105">
                    DOWNLOAD NOW — TZS 2,500
                </button>
                <button class="border border-white/30 hover:bg-white/10 px-8 py-4 rounded-full font-bold transition">
                    LISTEN TO PREVIEW
                </button>
            </div>
        </div>
    </header>

    <section class="container mx-auto px-6 py-16">
        <div class="flex justify-between items-end mb-12">
            <div>
                <h3 class="text-3xl font-bold">Latest Catalogue</h3>
                <div class="h-1 w-20 bg-orange-500 mt-2"></div>
            </div>
            <p class="text-gray-400 hidden md:block">Showing all tracks from The Blaq Falconz</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <?php
            $res = mysqli_query($conn, "SELECT * FROM songs LIMIT 10");
            if(mysqli_num_rows($res) > 0):
                while($row = mysqli_fetch_assoc($res)): ?>
                <div class="group bg-gray-800/50 rounded-2xl p-4 border border-gray-700 hover:border-orange-500/50 transition duration-300">
                    <div class="relative overflow-hidden rounded-xl aspect-square mb-4">
                        <img src="uploads/<?php echo $row['cover_image']; ?>" 
                             class="w-full h-full object-cover group-hover:scale-110 transition duration-500"
                             onerror="this.src='https://via.placeholder.com/300?text=No+Cover'">
                        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 flex items-center justify-center transition">
                             <svg class="w-12 h-12 text-white" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z"></path></svg>
                        </div>
                    </div>
                    <h4 class="text-lg font-bold truncate"><?php echo $row['title']; ?></h4>
                    <p class="text-gray-400 text-sm mb-4">The Blaq Falconz</p>
                    <div class="flex items-center justify-between">
                        <span class="text-orange-400 font-mono font-bold"><?php echo number_format($row['price']); ?> TZS</span>
                        <button onclick="openPay('<?php echo $row['title']; ?>', '<?php echo $row['price']; ?>')" 
                                class="text-xs font-bold bg-white text-black px-3 py-1.5 rounded-lg hover:bg-orange-500 hover:text-white transition">
                            BUY
                        </button>
                    </div>
                </div>
                <?php endwhile; 
            else: ?>
                <?php for($i=1; $i<=4; $i++): ?>
                <div class="opacity-30 bg-gray-800 rounded-2xl p-4 border border-gray-700">
                    <div class="bg-gray-700 w-full aspect-square rounded-xl mb-4"></div>
                    <div class="h-4 bg-gray-700 w-3/4 mb-2"></div>
                    <div class="h-4 bg-gray-700 w-1/4"></div>
                </div>
                <?php endfor; ?>
            <?php endif; ?>
        </div>
    </section>

    <footer class="bg-black py-20 border-t border-gray-800">
        <div class="container mx-auto px-6 text-center">
            <h4 class="text-2xl font-bold mb-4">Support The Art</h4>
            <p class="text-gray-500 max-w-md mx-auto mb-8">Direct donations help us keep making music. You can use our Lipa Number for any amount.</p>
            <div class="inline-block border-2 border-orange-500 rounded-2xl p-6">
                <p class="text-sm uppercase tracking-widest text-orange-500 mb-2 font-bold">Lipa Number (Vodacom)</p>
                <p class="text-5xl font-black tracking-tighter italic">556677</p>
            </div>
            <p class="mt-12 text-gray-600 text-xs">© 2026 The Blaq Falconz. All Rights Reserved.</p>
        </div>
    </footer>

    <div id="payModal" class="hidden fixed inset-0 bg-black/90 z-[100] flex items-center justify-center p-4 backdrop-blur-sm">
        <div class="bg-gray-800 p-8 rounded-3xl max-w-sm w-full text-center border border-white/10 shadow-2xl">
            <div class="w-16 h-16 bg-orange-600 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
            </div>
            <h3 class="text-2xl font-bold mb-2 uppercase" id="modalTitle">Lipa Number</h3>
            <p class="text-gray-400 mb-6 italic text-sm">Payment for: <span id="songLabel" class="text-white not-italic font-bold"></span></p>
            
            <div class="bg-black/50 p-6 rounded-2xl border border-dashed border-gray-600 mb-6">
                <p class="text-xs text-gray-500 uppercase mb-2">Merchant Number</p>
                <p class="text-4xl font-black text-orange-500">556677</p>
                <p class="text-xs text-gray-500 mt-2 uppercase">The Blaq Falconz</p>
            </div>

            <p class="text-sm text-gray-400 mb-6">Amount: <span id="modalPrice" class="text-white font-bold"></span> TZS</p>
            
            <button onclick="document.getElementById('payModal').classList.add('hidden')" 
                    class="w-full bg-white text-black py-3 rounded-xl font-bold hover:bg-gray-200 transition">
                Close
            </button>
        </div>
    </div>

    <script>
        function openPay(title, price) {
            document.getElementById('modalTitle').innerText = "Payment";
            document.getElementById('songLabel').innerText = title;
            document.getElementById('modalPrice').innerText = Number(price).toLocaleString();
            document.getElementById('payModal').classList.remove('hidden');
        }
    </script>
</body>
</html>