// مصفوفة الصور (ضع روابط الصور هنا)
let images = [
    "images/Ads/1.png",
    "images/Ads/2.webp",
    "images/Ads/3.jpg",
    "images/Ads/4.webp",
    "images/Ads/5.webp"
];

const dots_container = document.getElementById('dots-container');

// إنشاء النقاط
images.forEach(() => {
    const dot = document.createElement('div');
    dot.className = "dot";
    dots_container.appendChild(dot);
});

const dots = document.querySelectorAll(".dot");

let currentIndex = 0;
let interval;

// دالة لتغيير الصورة
function changeImage(index) {
    const imageElement = document.getElementById("dynamic-image");
    imageElement.src = images[index];

    // تحديث الدوائر
    dots.forEach((dot, i) => {
        dot.classList.toggle("active", i === index);
    });

    currentIndex = index;
}

// دالة للصورة التالية
function nextImage() {
    currentIndex = (currentIndex + 1) % images.length;
    changeImage(currentIndex);
}

// دالة للصورة السابقة
function prevImage() {
    currentIndex = (currentIndex - 1 + images.length) % images.length;
    changeImage(currentIndex);
}

// بدء الحركة التلقائية
function startAutoChange() {
    interval = setInterval(nextImage, 3000);
}

// إيقاف الحركة التلقائية
function stopAutoChange() {
    clearInterval(interval);
}

// الأزرار
document.getElementById('next-btn').addEventListener('click', () => {
    stopAutoChange();
    nextImage();
    startAutoChange();
});

document.getElementById('prev-btn').addEventListener('click', () => {
    stopAutoChange();
    prevImage();
    startAutoChange();
});

// تشغيل تلقائي
startAutoChange();

// النقر على النقاط
dots.forEach((dot, index) => {
    dot.addEventListener('click', () => {
        stopAutoChange();
        changeImage(index);
        startAutoChange();
    });
});

// عرض أول صورة
changeImage(0);