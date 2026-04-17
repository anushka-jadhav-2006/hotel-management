/* ==========================================
   Royal Stay Hotel - Global JavaScript
   script.js
========================================== */

/* ==========================================
   Shortcut Selector Functions
========================================== */

function $(id){
    return document.getElementById(id);
}

function qs(selector){
    return document.querySelector(selector);
}

function qsa(selector){
    return document.querySelectorAll(selector);
}

/* ==========================================
   Popup Alert Function
========================================== */

function showAlert(message, type = "success")
{
    let popup = document.createElement("div");
    popup.className = "custom-popup";
    popup.innerText = message;

    popup.style.position = "fixed";
    popup.style.top = "20px";
    popup.style.right = "20px";
    popup.style.padding = "14px 20px";
    popup.style.borderRadius = "10px";
    popup.style.color = "#000";
    popup.style.fontWeight = "600";
    popup.style.zIndex = "9999";
    popup.style.boxShadow = "0 10px 25px rgba(0,0,0,0.25)";
    popup.style.transition = "0.4s";

    if(type === "error"){
        popup.style.background = "#ff4d4d";
        popup.style.color = "#fff";
    }
    else{
        popup.style.background = "gold";
    }

    document.body.appendChild(popup);

    setTimeout(() => {
        popup.style.opacity = "0";
        popup.style.transform = "translateY(-15px)";
    }, 2200);

    setTimeout(() => {
        popup.remove();
    }, 2700);
}

/* ==========================================
   Register Validation
========================================== */

function validateRegister()
{
    let username = $("username")?.value.trim();
    let email = $("email")?.value.trim();
    let password = $("password")?.value;
    let confirm = $("confirm_password")?.value;

    if(!username || !email || !password || !confirm)
    {
        showAlert("Please fill all fields.", "error");
        return false;
    }

    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if(!emailPattern.test(email))
    {
        showAlert("Enter valid email address.", "error");
        return false;
    }

    if(password.length < 6)
    {
        showAlert("Password must be at least 6 characters.", "error");
        return false;
    }

    if(password !== confirm)
    {
        showAlert("Passwords do not match.", "error");
        return false;
    }

    showAlert("Validation Passed");
    return true;
}

/* ==========================================
   Live Password Match Check
========================================== */

function passwordMatchCheck()
{
    let pass = $("password");
    let confirm = $("confirm_password");

    if(pass && confirm)
    {
        confirm.addEventListener("keyup", function(){

            if(confirm.value === "")
            {
                confirm.style.borderColor = "";
                return;
            }

            if(pass.value === confirm.value)
            {
                confirm.style.borderColor = "limegreen";
            }
            else
            {
                confirm.style.borderColor = "red";
            }
        });
    }
}

/* ==========================================
   Login Validation
========================================== */

function validateLogin()
{
    let user = $("login_input")?.value.trim();
    let password = $("password")?.value.trim();

    if(!user || !password)
    {
        showAlert("Please enter login details.", "error");
        return false;
    }

    return true;
}

/* ==========================================
   Booking Validation
========================================== */

function validateBooking()
{
    let fullname = $("fullname")?.value.trim();
    let phone = $("phone")?.value.trim();
    let email = $("email")?.value.trim();
    let room = $("room_type")?.value;
    let checkin = $("checkin_date")?.value;
    let checkout = $("checkout_date")?.value;
    let guests = $("guests")?.value.trim();

    if(!fullname || !phone || !email || !room || !checkin || !checkout || !guests)
    {
        showAlert("Please fill all booking fields.", "error");
        return false;
    }

    if(phone.length < 10)
    {
        showAlert("Enter valid phone number.", "error");
        return false;
    }

    if(new Date(checkout) <= new Date(checkin))
    {
        showAlert("Check-out must be after Check-in.", "error");
        return false;
    }

    if(guests <= 0)
    {
        showAlert("Guests must be at least 1.", "error");
        return false;
    }

    showAlert("Booking Submitted Successfully");
    return true;
}

/* ==========================================
   Date Restriction (Today Min Date)
========================================== */

function setMinDates()
{
    let today = new Date().toISOString().split("T")[0];

    let checkin = $("checkin_date");
    let checkout = $("checkout_date");

    if(checkin) checkin.min = today;
    if(checkout) checkout.min = today;

    if(checkin && checkout)
    {
        checkin.addEventListener("change", function(){
            checkout.min = checkin.value;
        });
    }
}

/* ==========================================
   Mobile Navbar Toggle
========================================== */

function navbarToggle()
{
    let menuBtn = $(".menu-btn");
    let navMenu = $(".nav-links");

    if(menuBtn && navMenu)
    {
        menuBtn.addEventListener("click", function(){
            navMenu.classList.toggle("active");
        });
    }
}

/* ==========================================
   Smooth Scroll
========================================== */

function smoothScroll()
{
    qsa('a[href^="#"]').forEach(link => {

        link.addEventListener("click", function(e){

            let targetId = this.getAttribute("href");

            if(targetId.length > 1)
            {
                e.preventDefault();

                let target = qs(targetId);

                if(target)
                {
                    target.scrollIntoView({
                        behavior:"smooth",
                        block:"start"
                    });
                }
            }
        });
    });
}

/* ==========================================
   Auto Hide Flash Messages
========================================== */

function autoHideMessages()
{
    let msg = qs(".message");

    if(msg)
    {
        setTimeout(() => {
            msg.style.opacity = "0";
            msg.style.transition = "0.4s";
        }, 2500);
    }
}

/* ==========================================
   Initialize All Functions
========================================== */

document.addEventListener("DOMContentLoaded", function(){

    passwordMatchCheck();
    navbarToggle();
    smoothScroll();
    setMinDates();
    autoHideMessages();

});