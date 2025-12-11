<!-- Footer -->
<footer class="bg-gray-900 text-gray-300 py-12 border-t border-gray-800">
    <div class="container mx-auto px-4 grid grid-cols-1 md:grid-cols-4 gap-8">
        <div class="col-span-1 md:col-span-2">
            <div class="flex items-center gap-2 mb-4">
                <div class="w-8 h-8 bg-blue-600 rounded flex items-center justify-center text-white font-bold">ع</div>
                <span class="text-2xl font-bold text-white">مكتب عناني</span>
            </div>
            <p class="text-gray-400 mb-6 max-w-sm">
                شريكك الموثوق في النجاح المالي والإداري. نقدم خدمات احترافية بمعايير عالمية لمساعدة عملائنا على النمو والازدهار.
            </p>
        </div>

        <div>
            <h4 class="text-white font-bold mb-4">روابط سريعة</h4>
            <ul class="space-y-2">
                <li><a href="{{ route('home') }}" class="hover:text-blue-400 transition-colors">الرئيسية</a></li>
                <li><a href="{{ route('about') }}" class="hover:text-blue-400 transition-colors">من نحن</a></li>
            </ul>
        </div>

        <div>
            <h4 class="text-white font-bold mb-4">خدماتنا</h4>
            <ul class="space-y-2">
                <li><a href="{{ route('services.audit') }}" class="hover:text-blue-400 transition-colors">التدقيق والمراجعة</a></li>
                <li><a href="{{ route('services.tax') }}" class="hover:text-blue-400 transition-colors">الضرائب</a></li>
                <li><a href="{{ route('services.corporate') }}" class="hover:text-blue-400 transition-colors">تأسيس الشركات</a></li>
                <li><a href="{{ route('services.advisory') }}" class="hover:text-blue-400 transition-colors">الاستشارات المالية</a></li>
            </ul>
        </div>
    </div>
    <div class="container mx-auto px-4 mt-12 pt-8 border-t border-gray-800 text-center text-sm text-gray-500">
        <p>جميع الحقوق محفوظة © <span id="footer-year"></span> مكتب عناني للمحاسبة والمراجعة.</p>
    </div>
</footer>

<script>
    // Update footer year
    const footerYear = document.getElementById('footer-year');
    if (footerYear) {
        footerYear.textContent = new Date().getFullYear();
    }
</script>
