<?php

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-amber-50 via-white to-stone-50 min-h-screen flex items-center justify-center">
    <div class="w-full max-w-md bg-white/90 backdrop-blur-sm p-8 rounded-2xl shadow-2xl border border-amber-100">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-amber-900 mb-2">เข้าสู่ระบบ</h1>
            <p class="text-stone-600">ระบบลงทะเบียนเรียนออนไลน์</p>
        </div>
        
        <form action="login" method = 'POST' class="space-y-6">
            <div>
                <label class="block text-amber-800 font-medium mb-2">อีเมล</label>
                <input type="text" name='email' class="w-full px-4 py-3 border border-amber-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500 bg-white/80 transition-all duration-200" placeholder="กรอกอีเมลของคุณ" />
            </div>
            <div>
                <label class="block text-amber-800 font-medium mb-2">รหัสผ่าน</label>
                <input type="password" name='password' class="w-full px-4 py-3 border border-amber-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500 bg-white/80 transition-all duration-200" placeholder="กรอกรหัสผ่านของคุณ" />
            </div>
            <div class="pt-4">
                <input type="submit" class="w-full px-6 py-3 bg-gradient-to-r from-amber-600 to-amber-700 text-white rounded-lg font-medium hover:from-amber-700 hover:to-amber-800 transition-all duration-200 transform hover:scale-105 shadow-lg cursor-pointer" value="เข้าสู่ระบบ" />
            </div>
        </form>
    </div>


</body>
</html>