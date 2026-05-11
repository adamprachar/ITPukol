// 1. Validace registračního formuláře na straně klienta
const regForm = document.querySelector('form[action="registrace.php"]');
if (regForm) {
    regForm.addEventListener('submit', function(e) {
        const heslo = document.getElementById('heslo').value;
        const heslo2 = document.getElementById('heslo2').value;

        if (heslo.length < 6) {
            e.preventDefault();
            alert('JavaScript varování: Heslo musí mít alespoň 6 znaků!');
        } else if (heslo !== heslo2) {
            e.preventDefault();
            alert('JavaScript varování: Hesla se neshodují!');
        }
    });
}

// 2. Interaktivní potvrzení přidání do košíku
const addButtons = document.querySelectorAll('.add-btn');
addButtons.forEach(button => {
    button.addEventListener('click', function() {
        // Jen vizuální zpětná vazba pro UX
        this.innerText = 'Přidáno! ✓';
        this.style.backgroundColor = '#28a745';
        
        setTimeout(() => {
            this.innerText = '+ Do košíku';
            this.style.backgroundColor = ''; 
        }, 1000);
    });
});