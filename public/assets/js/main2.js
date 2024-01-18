document.addEventListener("DOMContentLoaded", function () {
  function OTPInput() {
    const inputs = document.querySelectorAll("#otp > *[id]");
    for (let i = 0; i < inputs.length; i++) {
      inputs[i].addEventListener("keydown", function (event) {
        if (event.key === "Backspace") {
          inputs[i].value = "";
          if (i !== 0) inputs[i - 1].focus();
        } else {
          if (i === inputs.length - 1 && inputs[i].value !== "") {
            return true;
          } else if (event.keyCode > 47 && event.keyCode < 58) {
            inputs[i].value = event.key;
            if (i !== inputs.length - 1) inputs[i + 1].focus();
            event.preventDefault();
          } else if (event.keyCode > 64 && event.keyCode < 91) {
            inputs[i].value = String.fromCharCode(event.keyCode);
            if (i !== inputs.length - 1) inputs[i + 1].focus();
            event.preventDefault();
          }
        }
      });
    }
  }

  OTPInput();

  const fnameMessage = document.getElementById("fname"); 
  const lnameMessage = document.getElementById("lname");
  const emailMessage = document.getElementById("emlinput");
  const phnMessage = document.getElementById("phninput");
  const lastNameInpt = document.getElementById("last-name");
  const firstNameInpt = document.getElementById("first-name"); 
  const emailValueInpt = document.getElementById("eml");
  const phoneNumValueInpt = document.getElementById("phn");
  const emailCheckbox = document.getElementById("emailCheckbox");
  const phoneNum = document.getElementById("phn");
  const email = document.getElementById("eml");
  const forwardButton = document.getElementById("forwardButton");
  const otpForm = document.getElementById("otp-form");
  const emailForm = document.getElementById("email_form");

  const successForm = document.getElementById("success");
  const validate = document.getElementById("validate");
  forwardButton.disabled = false;

  emailCheckbox.addEventListener("click", (e) => {
    if (emailCheckbox.checked) {
      email.style.display = "none";
      emailMessage.classList.remove('errorMessage')
      emailValueInpt.classList.remove('inputValidation')
      emailMessage.textContent = '';
      phnMessage.textContent = 'required';
      phnMessage.classList.add('errorMessage')
      phoneNumValueInpt.classList.add('inputValidation')
      phoneNum.style.display = "block";
      $("#phn").intlTelInput({
        initialCountry: "in",
        separateDialCode: true,
      });
    } else {
      emailMessage.textContent = 'required';
      emailMessage.classList.add('errorMessage')
      emailValueInpt.classList.add('inputValidation')
      phoneNumValueInpt.classList.remove('inputValidation')
      phnMessage.textContent = '';
      phnMessage.classList.remove('errorMessage')
      phoneNum.style.display = "none";
      email.style.display = "block";
      $("#phn").intlTelInput("destroy");
    }
  });

  function validateEmailForm() {
    const firstName = document.getElementById("first-name").value.trim();
    const lastName = document.getElementById("last-name").value.trim();
    const emailValue = document.getElementById("eml").value.trim();
    const phoneNumValue = document.getElementById("phn").value.trim();
    if (firstName === '' || lastName === '' || emailValue === '') {
      fnameMessage.textContent = 'required';
      fnameMessage.classList.add('errorMessage')
      firstNameInpt.classList.add('inputValidation')
      lnameMessage.textContent = 'required';
      lnameMessage.classList.add('errorMessage')
      lastNameInpt.classList.add('inputValidation')
      emailMessage.textContent = 'required';
      emailMessage.classList.add('errorMessage')
      emailValueInpt.classList.add('inputValidation')
      // phnMessage.textContent = 'phn required';
      // phnMessage.classList.add('errorMessage')
      phoneNumValueInpt.classList.add('inputValidation')
      return;
    }

    return true;
  }

  function validateOTPForm() {
    const otpInputs = document.querySelectorAll("#otp > *[id]");
    const otpValue = Array.from(otpInputs)
      .map((input) => input.value)
      .join("");

    if (otpValue.length !== otpInputs.length) {
      alert("Please enter the complete OTP.");
      return false;
    }

    return true;
  }

  function handleForward() {
    if (validateEmailForm()) {
      emailForm.style.display = "none";
      otpForm.style.display = "block";
      forwardButton.style.display = "none";
      otpForm.scrollIntoView({ behavior: "smooth" });
    }
  }

  forwardButton.addEventListener("click", (e) => {
    e.preventDefault();
    handleForward();
  });

  validate.addEventListener("click", () => {
    if (validateOTPForm()) {
      // Your verification logic here
      const isVerificationSuccessful = true;

      if (isVerificationSuccessful) {
        otpForm.style.display = "none";
        successForm.style.display = "block";
      }
    }
  });
});
