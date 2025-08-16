
    function showSection(sectionId) {
        // إخفاء جميع الأقسام
        document.querySelectorAll('.section').forEach(section => {
            section.style.display = 'none';
        });

        // إظهار القسم المطلوب فقط
        document.getElementById(sectionId).style.display = 'block';
    }

    function showSection(sectionId) {
        document.querySelectorAll('.section').forEach(section => {
            section.style.display = 'none';
        });
        document.getElementById(sectionId).style.display = 'block';
    }