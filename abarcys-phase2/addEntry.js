
document.querySelector("#blogForm").addEventListener("reset",checkClear)

function checkClear(e){
if(confirm("Are you sure you want to CLEAR all input")){
}
else{
    e.preventDefault()
}
}
document.querySelector("#blogForm").addEventListener("submit",checkSubmit)

function checkSubmit(h){
const title = document.querySelector("#title").value
const content = document.querySelector("#blogContent").value
var title_input = true
var content_input = true

document.querySelector("#title").style.background = "white"
document.querySelector("#title").style.color = "black"

document.querySelector("#blogContent").style.background = "white"
document.querySelector("#blogContent").style.color = "black"

if(title.length ==0){
    document.querySelector("#title").style.background = "green"
    document.querySelector("#title").style.color = "white"
    var title_input = false
}
if(content.length ==0){
    document.querySelector("#blogContent").style.background = "green"
    document.querySelector("#blogContent").style.color = "white"
    var content_input = false
}
if(!content_input && !title_input){
    alert("Both TITLE and CONTENT need to be filled in")
    h.preventDefault()
}
else if(!content_input){
    alert("CONTENT needs to be filled in")
    h.preventDefault()
}
else if(!title_input){
    alert("TITLE needs to be filled in")
    h.preventDefault()
}
}