// جلب بيانات الفرص


fetch('../php/get_tarningmanage.php?email=' +email)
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
        tableBody.innerHTML = `<tr><td colspan="8">خطأ في البيانات</td></tr>`;
        return;
    }

    if (data.length === 0) {
        tableBody.innerHTML = `<tr><td colspan="8">لا توجد فرص تدريب متاحة</td></tr>`;
        return;
    }

    data.forEach(item => {
        const row = document.createElement('tr');

        row.innerHTML = `
            <td>${item.title}</td>
            <td>${item.description}</td>
            <td>${item.duration}</td>
            <td>${item.seats}</td>
            <td>${item.start_date}</td>
            <td>${item.status}</td>
            <td><button onclick="updatetraning(${item.ID})">تعديل</button></td>
            <td><button onclick="deletetraning(${item.ID})">حذف</button></td>
        `;

        tableBody.appendChild(row);
    });
}

// التقديم على الفرصة
function deletetraning(id) {

    if (confirm('هل أنت متأكد أنك تريد حذف فرصة التدريب هذه؟')) {
        fetch(`../php/delete.php?id=${id}`)
        .then(response => response.json())
        .then(data => {
            console.log("APP RESPONSE:", data);
            if (data.status === "success") {
                alert('لقد تمت عملية الحذف بنجاح.');
                window.location.href = `../html/company.php?email=${email}`;
            } else {
                alert(data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('حدث خطأ في الاتصال بالسيرفر');
        });
    }
}



function updatetraning(id) {

                window.location.href = `../html/updatetrainingopportunity.php?id=${id}&email=${email}`;
      
}