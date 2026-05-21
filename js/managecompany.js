fetch('../php/get_company.php')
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

            <td>${item.companyName}</td>
            <td>${item.email}</td>
            <td>${item.commercialRegister}</td>
            <td><img src="../images/${item.image}"></td>
            <td><button onclick="deletetraning(${item.ID})">حذف</button></td>
        `;

        tableBody.appendChild(row);
    });
}

// التقديم على الفرصة
function deletetraning(id) {

    if (confirm('سوف يتم حذف الشركة مع جميع الفرص التدربية الخاصه بها والطلبات. أنت متأكد أنك تريد حذف هذه الشركة؟')) {
        fetch(`../php/deletecompany.php?id=${id}`)
        .then(response => response.json())
        .then(data => {
            console.log("APP RESPONSE:", data);
            if (data.status === "success") {
                alert('لقد تمت عملية الحذف بنجاح.');
                window.location.href = `../html/universityadmin.php?email=${email}`;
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


