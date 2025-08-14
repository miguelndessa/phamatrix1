const greenHeaders = ["all-medicaments", "details", "search-medicament"]

const endPoint = document.location.href.split('/').pop()

if(greenHeaders.includes(endPoint)){
    document.querySelector("header").classList.add("green-header")
}else if(endPoint !== "login" && endPoint !== "signup"){
    document.querySelector("header").classList.add("white-header")
}

if(endPoint === 'details'){
    document.querySelector('footer').style.position = 'absolute'
}