<footer class="bg-gradient-to-r from-stone-100 to-amber-50 mt-12 py-6 border-t border-amber-200">
    <div class="container mx-auto text-center">
        <p class="text-stone-600 font-medium">&copy; <?= date('Y') ?>. All rights reserved by Aj.M.</p>
        <p class="text-amber-600 text-sm mt-2">ระบบลงทะเบียนเรียนออนไลน์</p>
    </div>
</footer>
<script>
    function confirmSubmission() {
        return confirm("ต้องการลงทะเบียนจริงหรือไม่คับโบร๋");
    }
    function confirmDelete() {
        return confirm("ต้องการถอนรายวิชาจริงหรอคับโบร๋");
    }
</script>