
let question = document.querySelectorAll(".question");

question.forEach(question => {
  question.addEventListener("click", event => {
    const active = document.querySelector(".question.active");
    if(active && active !== question ) {
      active.classList.toggle("active");
      active.nextElementSibling.style.maxHeight = 0;
    }
    question.classList.toggle("active");
    const answer = question.nextElementSibling;
    if(question.classList.contains("active")){
      answer.style.maxHeight = answer.scrollHeight + "px";
    } else {
      answer.style.maxHeight = 0;
    }
  })
})




// function check() {
//     var name = document.getElementById('name').value;
//     var phone = document.getElementById("phone").value;
// var email = document.getElementById("email").value;

// if (name == undefined || name == '') {
//     alert('name required');
//     document.insc.name.focus();
//     return false;
// }
   
// if (phone == undefined || phone == '' || phone.length != 8) {
//     alert('Phone number required');
//     document.insc.phone.focus();
//     return false;
// }

// if (email == undefined || email == '') {
//     alert('email is required');
//     return false;
// }
// var atpos = email.indexOf('@');

// var dotpos = email.lastIndexOf('.');

// if (atpos < 1 || dotpos < atpos + 2 || dotpos + 2 >= email.length) {
//     alert('email is wrong');
//     document.insc.choice.focus();
//     return false;
// }

// }

function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(String(email).toLowerCase());
  }

  function validateName(name) {
    const re = /^[A-Za-z]+$/;
    return re.test(String(name));
  }

  function check() {
    const name = document.getElementById('name').value;
    const email = document.getElementById('email').value;
    const phone = document.getElementById('phone').value;
    
    if (!name) {
      alert("Name is required");
      document.insc.name.focus();
      return false;
    } else if (!validateName(name)) {
      alert("Name must contain only alphabets");
      document.insc.name.focus();
      return false;
    }
    
    if (!email) {
      alert("Email is required");
      document.insc.email.focus();
      return false;
    } else if (!validateEmail(email)) {
      alert("Please enter a valid email address");
      document.insc.email.focus();
      return false;
    }

    if (!phone) {
      alert("Phone number is required");
      document.insc.phone.focus();
      return false;
    }
    return true;
  }



