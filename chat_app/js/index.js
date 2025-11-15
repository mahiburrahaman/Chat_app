// ====================== JS CODE===============
// ------------------------------------------------
// -------------Password hide and show----------
// ------------------------------------
// let passfield = document.querySelector(".form .password input[type = 'password']");
// let toggleit = document.querySelector(".form .password i");

// toggleit.onclick = () =>{
//     if(passfield.type === "password"){
//         passfield.type = "text";
//         toggleit.classList.add("active");
//     }
//     else{
//         passfield.type = "password";
//         toggleit.classList.remove("active");
//     }
// }



// ------------jquery code--------------
$(document).ready(function(){
    let pass = $(".form .pass input[type = 'password']");
    let confirm_pass = $(".form .con_pass input[type = 'password']");
    let togglebtn = $(".form .pass i");
    let con_togglebtn = $(".form .con_pass i");

    $(togglebtn).click(function(){
        if(pass.prop('type') === 'password'){
            pass.attr('type','text');
            $(this).addClass("active");
        }
        else{
            pass.attr('type','password');
            $(this).removeClass("active"); 
        }
    })
    $(con_togglebtn).click(function(){
        if(confirm_pass.prop('type') === 'password'){
            confirm_pass.attr('type','text');
            $(this).addClass("active");
        }
        else{
            confirm_pass.attr('type','password');
            $(this).removeClass("active"); 
        }
    })
    
})