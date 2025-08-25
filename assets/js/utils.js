function showNavPopup() {
    let popup = document.querySelector(".nav-popup");
    if(popup.style.display == "none" || popup.style.display == "") {
        popup.style.display = "flex";
    } else {
        popup.style.display = "none";
    }
}