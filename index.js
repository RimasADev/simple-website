
function myFunction() {
    document.getElementById("myDropdown").classList.toggle("show");
  }
window.onclick = function(event) {
    if (event.target.matches('#coursebtn')) {
       var courses = document.getElementById("courses");
       courses.style.display ="block";
    }

}