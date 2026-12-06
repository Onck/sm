<?php 
$page_title = "Chat";
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/menu.php';
require_once __DIR__ . '/../includes/navbar_top.php';
require_once __DIR__ . '/../includes/navbar_bottom.php';
?>

<div class="page_chat">
    <p>Selamat datang. Kami hadir untuk menghadirkan pengalaman digital yang sederhana, andal, dan bermanfaat dalam membantu aktivitas Anda sehari-hari.</p>
    <br>
    <p>Kami percaya bahwa teknologi seharusnya mempermudah, bukan mempersulit. Fokus utama kami adalah merancang solusi yang intuitif, aman, dan relevan agar Anda dapat bekerja, terhubung, dan berkembang dengan lebih efisien.</p>
    <br>
    <p><strong>Kemudahan Penggunaan:</strong> Antarmuka yang bersih dan dirancang agar mudah dipahami oleh siapa saja.</p>
    <br>
    <p><strong>Keandalan & Keamanan:</strong> Komitmen untuk menjaga stabilitas layanan serta melindungi privasi dan data pengguna.</p>
    <br>
    <p><strong>Pembaruan Berkelanjutan:</strong> Kami terus mendengarkan masukan pengguna untuk menyempurnakan fitur dan menghadirkan peningkatan secara berkala.</p>
    <br>
    <p>Kepuasan dan kenyamanan pengguna adalah prioritas utama kami. Setiap detail dikembangkan dengan perhatian penuh pada kualitas, transparansi, dan dukungan yang responsif.</p>
    <br>
    <p>Punya pertanyaan, saran, atau peluang kerja sama? Jangan ragu untuk menghubungi kami melalui saluran kontak resmi yang tersedia. Kami senang mendengar dari Anda.</p>
    <br>
    
    <div class="area_chat">
        <textarea class="input_chat" id="input_chat" placeholder="Chat..." type="text"></textarea>
        <button class="sent_chat" id="sent_chat" type="button">></button>
    </div>
</div>

<?php 
require_once __DIR__ . '/../includes/footer.php'; 
?>
