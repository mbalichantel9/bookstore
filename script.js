//opening and closing of the side bar menu
function openFunction() {
    document.getElementById("menu").style.width = "300px";
    document.getElementById("main").style.marginLeft = "300px";
}

function closeFunction() {
    document.getElementById("menu").style.width = "0px";
    document.getElementById("main").style.marginLeft = "0px";
    document.getElementById("main").innerHTML = "&#9776;";
}