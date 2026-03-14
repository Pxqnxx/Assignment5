<?php
$my_course = getMyCourseById($_SESSION['user']['user_id']);
$myDetailStudent = getDetailStudentById($_SESSION['user']['user_id']);
?>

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
    
    <div class="container mx-auto mt-10 p-8 bg-white/80 backdrop-blur-sm rounded-2xl shadow-xl border border-amber-100 mb-8">
        <h2 class="text-2xl font-bold text-amber-900 mb-6 pb-3 border-b border-amber-200">ข้อมูลนักเรียน</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-gradient-to-r from-stone-50 to-amber-50 p-6 rounded-xl border border-amber-200">
                <p class="text-stone-700 mb-3"><span class="font-semibold text-amber-800">ชื่อ:</span> <?= $myDetailStudent['first_name'] ?></p>
                <p class="text-stone-700 mb-3"><span class="font-semibold text-amber-800">นามสกุล:</span> <?= $myDetailStudent['last_name'] ?></p>
                <p class="text-stone-700 mb-3"><span class="font-semibold text-amber-800">วันเกิด:</span> <?= $myDetailStudent['date_of_birth'] ?></p>
                <p class="text-stone-700"><span class="font-semibold text-amber-800">เบอร์โทรศัพท์:</span> <?= $myDetailStudent['phone_number'] ?></p>
            </div>
            
            <div class="bg-gradient-to-r from-amber-50 to-white p-6 rounded-xl border border-amber-100">
                <h3 class="text-lg font-semibold text-amber-900 mb-4">สถิติการลงทะเบียน</h3>
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-stone-600">จำนวนวิชาที่ลงทะเบียน</span>
                        <span class="text-amber-700 font-bold text-xl"><?= count($my_course) ?></span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-stone-600">สถานะ</span>
                        <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-medium">กำลังศึกษา</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <main class="container mx-auto p-8 bg-white/80 backdrop-blur-sm rounded-2xl shadow-xl border border-amber-100">
        <h2 class="text-2xl font-bold text-amber-900 mb-6 pb-3 border-b border-amber-200">วิชาที่ลงทะเบียนเรียน</h2>
        <?php if (empty($my_course)) { ?>
            <div class="text-center py-12">
                <p class="text-stone-500 text-lg">ยังไม่ได้ลงทะเบียนวิชาใด</p>
                <a href="courses" class="inline-block mt-4 px-6 py-3 bg-gradient-to-r from-amber-600 to-amber-700 text-white rounded-lg font-medium hover:from-amber-700 hover:to-amber-800 transition-all duration-200 transform hover:scale-105 shadow-md">ดูรายวิชาที่เปิดสอน</a>
            </div>
        <?php } else { ?>
            <?php foreach ($my_course as $mc) { ?>
                <div class="bg-gradient-to-r from-stone-50 to-amber-50 p-6 rounded-xl mb-4 border border-amber-200 hover:shadow-lg transition-all duration-300">
                    <div class="flex justify-between items-center">
                        <div class="flex-1">
                            <h3 class="text-lg font-semibold text-amber-900"><?= $mc['course_code'] ?></h3>
                            <p class="text-stone-700 font-medium mt-1"><?= $mc['course_name'] ?></p>
                            <p class="text-stone-600 text-sm mt-2">อาจารย์: <?= $mc['instructor'] ?></p>
                            <p class="text-amber-600 text-sm mt-1">ลงทะเบียนเมื่อ: <?= $mc['enrollment_date'] ?></p>
                        </div>
                        <a href="/delete-courses?course_id=<?= $mc['course_id']?>" class="ml-4 px-4 py-2 bg-red-500 text-white rounded-lg font-medium hover:bg-red-600 transition-all duration-200 transform hover:scale-105 shadow-md" onclick="return confirmDelete()">ถอนรายวิชา</a>
                    </div>
                </div>
            <?php
            }
        ?>
        <?php } ?>
    </main>

    <?php
    include 'footer.php';
    ?>
</body>

</html>