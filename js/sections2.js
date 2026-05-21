const sectionsDiv = document.querySelector('.allsection');
// جلب البيانات من ملف PHP
fetch('../php/sections_only.php') // استبدل بمسار ملف PHP
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(sections => {
        console.log('Sections retrieved:', sections); // تسجيل البيانات
        sections.forEach(item => {
            const button = document.createElement('button');
            const image = document.createElement('img');
            image.src = "../images/"+item.imageurl;
            image.alt = item.title;
            const buttonText = document.createElement('span');
            buttonText.textContent = item.title;
            button.appendChild(image);
            button.appendChild(buttonText);
            button.classList.add('button');
       button.addEventListener('click', () => {
                createHTMLPage(item.ID);
            });
            sectionsDiv.appendChild(button);
        });
    })
    .catch(error => console.error('Error:', error));

    
    
 


    function createHTMLPage(html) {
    const editUrl = '../html/companyTraning.php?html=' + html + '&email=' + email;
    window.location.href = editUrl;
}






