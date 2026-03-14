<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-amber-50 via-white to-stone-50 min-h-screen">

<?php
    include 'header.php';
?>

<main class="container mx-auto mt-10 p-8 bg-white/80 backdrop-blur-sm rounded-2xl shadow-xl border border-amber-100">
    <div class="text-center">
        <h2 class="text-3xl font-bold text-amber-900 mb-4">สวัสดี <?php echo $data['name']; ?></h2>
        <p class="text-stone-600 text-lg mb-8">ยินดีต้อนรับสู่ระบบลงทะเบียนเรียนออนไลน์</p>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-12">
            <div class="bg-gradient-to-br from-amber-100 to-amber-50 p-6 rounded-xl border border-amber-200 hover:shadow-lg transition-all duration-300">
                <div class="text-4xl mb-4">📚</div>
                <h3 class="text-xl font-semibold text-amber-900 mb-2">รายวิชา</h3>
                <p class="text-stone-600">ดูรายวิชาที่เปิดสอนและลงทะเบียนเรียน</p>
            </div>
            
            <div class="bg-gradient-to-br from-stone-100 to-stone-50 p-6 rounded-xl border border-stone-200 hover:shadow-lg transition-all duration-300">
                <div class="text-4xl mb-4">👤</div>
                <h3 class="text-xl font-semibold text-stone-900 mb-2">ข้อมูลส่วนตัว</h3>
                <p class="text-stone-600">จัดการข้อมูลนักเรียนและวิชาที่ลงทะเบียน</p>
            </div>
            
            <div class="bg-gradient-to-br from-amber-50 to-white p-6 rounded-xl border border-amber-100 hover:shadow-lg transition-all duration-300">
                <div class="text-4xl mb-4">🎓</div>
                <h3 class="text-xl font-semibold text-amber-800 mb-2">การศึกษา</h3>
                <p class="text-stone-600">ติดตามความคืบหน้าการเรียน</p>
            </div>
        </div>
    </div>
</main>

<?php
    include 'footer.php';
?>
</body>
</html>