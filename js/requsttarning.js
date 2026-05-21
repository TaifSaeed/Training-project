// جلب بيانات الفرص
fetch('../php/get_tarningrequste.php?email=' +email)
    .then(response => {
        if (!response.ok) {
            throw new Error('Network error: ' + response.statusText);
        }
        return response.json();
    })
    .then(data => {
        console.log("DATA:", data);
        display(data);
    })
    .catch(error => {
        console.error('Fetch error:', error);
        alert('فشل في تحميل البيانات');
    });


// عرض البيانات
function display(data) {
    const tableBody = document.querySelector('tbody');
    if (!tableBody) {
        console.error('No tbody found');
        return;
    }

    tableBody.innerHTML = '';
    // تحقق أن البيانات مصفوفة
    if (!Array.isArray(data)) {
        console.error('البيانات ليست مصفوفة:', data);
        tableBody.innerHTML = `<tr><td colspan="4">خطأ في البيانات</td></tr>`;
        return;
    }
    if (data.length === 0) {
        tableBody.innerHTML = `<tr><td colspan="4">لا توجد فرص تدريب متاحة</td></tr>`;
        return;
    }

    data.forEach(item => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${item.name}</td>
            <td>${item.title}</td>
            <td>${item.Company_status}</td>
            <td><button onclick="updatetraning(${item.ID})">تعديل</button></td>
        `;
        tableBody.appendChild(row);
    });
}

function updatetraning(id) {
                window.location.href = `../html/requeststatusupdate.php?id=${id}&email=${email}`;      
}