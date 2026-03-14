<?php

$courses = getCourses();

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

    <main class="container mx-auto mt-10 p-8 bg-white/80 backdrop-blur-sm rounded-2xl shadow-xl border border-amber-100">
        <h2 class="text-2xl font-bold text-amber-900 mb-8 pb-3 border-b border-amber-200">รายวิชาที่เปิดสอน</h2>
        <?php foreach ($courses as $c) { ?>
            <div class="bg-gradient-to-r from-stone-50 to-amber-50 p-6 rounded-xl mb-4 border border-amber-200 hover:shadow-lg transition-all duration-300">
                <div class="flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-semibold text-amber-900"><?= $c['course_code'] ?></h3>
                        <p class="text-stone-700 font-medium mt-1"><?= $c['course_name'] ?></p>
                        <p class="text-stone-600 text-sm mt-2">อาจารย์: <?= $c['instructor'] ?></p>
                    </div>
                    <form action="/enroll-courses" method="POST">
                        <input type="hidden" name="course_id" value="<?= $c['course_id'] ?>">
                        <?php if (checkEnrollment($_SESSION['user']['user_id'], $c['course_id'])) { ?>
                            <button class="px-6 py-3 bg-stone-300 text-stone-600 rounded-lg font-medium cursor-not-allowed" disabled >ลงทะเบียนแล้ว</button>
                        <?php } else { ?>
                            <button class="px-6 py-3 bg-gradient-to-r from-amber-600 to-amber-700 text-white rounded-lg font-medium hover:from-amber-700 hover:to-amber-800 transition-all duration-200 transform hover:scale-105 shadow-md" onclick="return confirmSubmission()">ลงทะเบียน</button>
                        <?php } ?>
                    </form>
                </div>
            </div>
        <?php
        }
        ?>
        sdfsdfsdfsd
    </main>

    <?php
    include 'footer.php';
    ?>

</body>

</html>