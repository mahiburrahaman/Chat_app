// let searchBar = document.querySelector(".users .search input");
// let searchIcon = document.querySelector(".users .search button");

// searchIcon.onclick = ()=>{
//     searchBar.classList.toggle("active");
//     searchBar.focus();
//     searchIcon.classList.toggle("active");
// }


// -------------------Jquery 
$(document).ready(function(){
    let searchText = $(".users .search .text")
    let searchBar = $(".users .search input");
    let searchIcon = $(".users .search button");
    $(searchIcon).click(function(){
        searchBar.toggleClass("active");
        searchBar.focus();
        searchIcon.toggleClass("active");
    });
    $(searchText).click(function(){
        searchBar.toggleClass("active");
        searchBar.focus();
        searchIcon.toggleClass("active");
    })

});