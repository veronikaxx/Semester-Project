const name = document.getElementById('name')
const email = document.getElementById('email')
const password = document.getElementById('password')
const password2 = document.getElementById('password2')
const form1 = document.getElementById('form1')
const form2 = document.getElementById('form2')


const errorElement = document.getElementById('error')

form1.addEventListener('submit', (e) => {
    let messages = []
    if (name.value === '' || name.value == null) {
        messages.push('Zadejte jméno prosím')
    }
    
    if (password.value.length < 8){
        messages.push('Heslo musí být alespoň 8 symbolů')

    }

    if (name.value.length > 20){
        messages.push('Jméno nesmí být delší než 20 symbolů')

    }


    if (password.value != password2.value){
        messages.push('Hesla se musí shodovat')

    }
    
    if (name.value.startsWith('.') ){
        messages.push('Jméno nesmí začínat tečkou')
    }
        
    if (name.value.startsWith('_') ){
        messages.push('Jméno nesmí začínat podtržítkem')
    }

    
    if (name.value.includes(' ') ){
        messages.push('Jméno nesmí obsahovat mezery')
    }

    if (!email.value.includes('@')  ){
        messages.push('Zadejte platný email')

    }

    if (messages.length > 0){
        e.preventDefault()
        errorElement.innerText = messages.join(', ')


    }

})

form2.addEventListener('submit', (e) => {
    let messages = []
    if (name.value === '' || name.value == null) {
        messages.push('Zadejte jméno prosím')
    }
    
    if (password.value.length < 8){
        messages.push('Heslo musí být alespoň 8 symbolů')

    }


    }

    if (messages.length > 0){
        e.preventDefault()
        errorElement.innerText = messages.join(', ')


    }

})