// جلب بيانات الفرص


fetch('../php/get_tarning.php?id=' +html)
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
        tableBody.innerHTML = `<tr><td colspan="7">خطأ في البيانات</td></tr>`;
        return;
    }

    if (data.length === 0) {
        tableBody.innerHTML = `<tr><td colspan="7">لا توجد فرص تدريب متاحة</td></tr>`;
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
            <td><button onclick="addtraning(${item.ID})">تقديم</button></td>
        `;

        tableBody.appendChild(row);
    });
}


// التقديم على الفرصة
function addtraning(id) {
    if (!email) {
        alert('الإيميل غير موجود');
        return;
    }

    if (confirm('هل أنت متأكد أنك تريد أن تنضم إلى هذه الفرصة؟')) {




        fetch(`../php/app.php?id=${id}&email=${email}`)
        .then(response => response.json())
        .then(data => {

            console.log("APP RESPONSE:", data);

            if (data.status === "success") {
                alert('لقد تم الانضمام إلى الفرصة');
                window.location.href = `../html/companyTraning.php?html=${html}&email=${email}`;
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