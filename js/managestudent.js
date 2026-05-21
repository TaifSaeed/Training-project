fetch('../php/get_student.php')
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
        tableBody.innerHTML = `<tr><td colspan="5">خطأ في البيانات</td></tr>`;
        return;
    }

    if (data.length === 0) {
        tableBody.innerHTML = `<tr><td colspan="5">لا توجد فرص تدريب متاحة</td></tr>`;
        return;
    }

    data.forEach(item => {
        const row = document.createElement('tr');

        row.innerHTML = `

            <td>${item.name}</td>
            <td>${item.email}</td>
            <td>${item.universityId}</td>
            <td>${item.major}</td>
            <td><button onclick="deletetraning(${item.ID})">حذف</button></td>
        `;

        tableBody.appendChild(row);
    });
}

// التقديم على الفرصة
function deletetraning(id) {

    if (confirm('سوف يتم حذف الطالب مع جميع الطلبات الخاصه به. أنت متأكد أنك تريد الحذف؟')) {
        fetch(`../php/deletestudent.php?id=${id}`)
        .then(response => response.json())
        .then(data => {
            console.log("APP RESPONSE:", data);
            if (data.status === "success") {
                alert('لقد تمت عملية الحذف بنجاح.');
                window.location.href = `../html/studentAdmain.php?email=${email}`;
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


