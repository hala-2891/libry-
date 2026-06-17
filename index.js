document.addEventListener("DOMContentLoaded", function () {
    const searchBox = document.querySelector(".search-box");
    const bookCards = document.querySelectorAll(".book-card");

    searchBox.addEventListener("input", function () {
        const searchText = searchBox.value.toLowerCase();

        bookCards.forEach(card => {
            const title = card.querySelector(".book-title").textContent.toLowerCase();
            const isbn = card.querySelector(".book-isbn").textContent.toLowerCase();

            if (title.includes(searchText) || isbn.includes(searchText)) {
                card.style.display = "flex"; // إظهار الكتاب إذا كان يطابق البحث
            } else {
                card.style.display = "none"; // إخفاء الكتاب إذا لم يكن متطابق
            }
        });
    });
});

// دالة إظهار/إخفاء قائمة الخيارات
function toggleOptions() {
    const menu = document.getElementById('optionsMenu');
    menu.classList.toggle('show');
}
