const name = document.getElementById('name')
const email = document.getElementById('email')
const password = document.getElementById('password')
const password2 = document.getElementById('password2')
const form = document.getElementById('form')

const errorElement = document.getElementById('error')

form1.addEventListener('submit', (e) => {
    let messages = []
    if (name.value === '' || name.value == null) {
        messages.push('Zadejte jméno prosím')
    }
    
    if (password.value.length < 8){
        messages.push('Heslo musí být alespoň 8 symbolů')

    }

    if (password.value != password2.value){
        messages.push('Hesla se musí shodovat')

    }

    if (messages.length > 0){
        e.preventDefault()
        errorElement.innerText = messages.join(', ')


    }

})