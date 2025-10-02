function showForm(formId) {
    document.querySelectorAll(".form-box").forEach(form => form.classList.remove("active"));
    document.getElementById(formId).classList.add("active");
}
function openMenu(){
    document.getElementById("menu").style.top="0"
}
function closeMenu(){
    document.getElementById("menu").style.top="-1000px"
}