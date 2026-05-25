let theme=document.getElementById("theme");

theme.onclick=function(){

document.body.classList.toggle("light");

if(document.body.classList.contains("light")){
document.body.style.background="white";
document.body.style.color="black";
}
else{
document.body.style.background="#050014";
document.body.style.color="white";
}

}