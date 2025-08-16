import "../styles/main.scss";

import $ from 'jquery';
import './components/header';
import './components/slider';
import './components/form';
import './components/popup'


// Your jQuery code here
console.log('%cmain.js line:6 $', 'color: #007acc;', $);

var modalTinyNoFooter = new tingle.modal({
  onClose: function () {
    console.log("close");
  },
  onOpen: function () {
    console.log("open");
  },
  beforeOpen: function () {
    console.log("before open");
  },
  beforeClose: function () {
    console.log("before close");
    return true;
  },
  cssClass: ["class1", "class2"],
});

var btn = document.querySelector(".js-tingle-modal-1");
btn.addEventListener("click", function () {
  modalTinyNoFooter.open();
});
var modalBlock = document.querySelector(".block-modal");
modalTinyNoFooter.setContent(modalBlock.innerHTML);

var closeButton = modalTinyNoFooter.modal.querySelector('.button--close');
closeButton.addEventListener('click', function() {
    modalTinyNoFooter.close();
    // console.log('click');
});

const $searchIcon = $('.search');
const $closeIcon = $('.search-close');
const $searchBar = $('.search-bar');

function toggleSearchBar() {
  if ($searchBar.css('display') === 'none' || !$searchBar.css('display')) {
    $searchBar.css('display', 'flex');
  } else {
    $searchBar.css('display', 'none');
  }
}

$searchIcon.on('click', toggleSearchBar);

$closeIcon.on('click', function() {
  $searchBar.css('display', 'none');
});

// Lấy tất cả các input và kết quả tìm kiếm
const searchInputs = document.querySelectorAll('[data-search-input]');
const searchResultsList = document.querySelectorAll('[data-search-results]');
const overlay = document.querySelector('.overlay');

function showSearchResults(input, results) {
  results.classList.remove('hidden');
  overlay.classList.remove('hidden');

  requestAnimationFrame(() => {
    results.style.opacity = '1';
    overlay.style.opacity = '1';
  });
}

function hideSearchResults(results) {
  results.style.opacity = '0';
  overlay.style.opacity = '0';

  setTimeout(() => {
    results.classList.add('hidden');
    overlay.classList.add('hidden');
  }, 300);
}

searchInputs.forEach((input, index) => {
  const results = searchResultsList[index];

  input.addEventListener('focus', () => showSearchResults(input, results));

  input.addEventListener('blur', () => hideSearchResults(results));

  results.addEventListener('mousedown', (event) => {
    event.preventDefault();
  });
});



$('#sign-up-link').on('click', function (event) {
  event.preventDefault();
  $('#login-form').addClass('hidden');
  $('#signup-form').removeClass('hidden');
});

$('#forget-link').on('click', function (event) {
  event.preventDefault();
  $('#login-form').addClass('hidden');
  $('#signup-form').addClass('hidden');
  $('#forget-form').removeClass('hidden');
});

$('.button--back').on('click', function () {
  $('#signup-form').addClass('hidden');
  $('#forget-form').addClass('hidden');
  $('#login-form').removeClass('hidden');
});

$('#signInBtn').on('click', function(event) {
  event.preventDefault();
  var emailInput = $('.email').val();
  $('#forget-form').addClass('hidden');
  $('#confirm-form').removeClass('hidden');
  $('#confirmationEmail').text(emailInput);
});

$('.button--back1').on('click', function () {
  $('#confirm-form').addClass('hidden');
  $('#forget-form').removeClass('hidden');
});

$('.button--close1, .button--close2, .button--close3').on('click', function() {
  modalTinyNoFooter.close();
});

$('.validate-form').each(function() {
  $(this).on('submit', function(event) {
    event.preventDefault();
    let isValid = validateForm(this);

    if (isValid) {
      let $submitButton = $(this).find('.signInBtn');
      let $loadingIcon = $(this).find('.loading');
      
      $submitButton.css('background', 'linear-gradient(0deg, rgba(255, 255, 255, 0.50) 0%, rgba(255, 255, 255, 0.50) 100%), var(--Color-Primary, #3449B7)');
      $submitButton.css('cursor', 'not-allowed');

      $submitButton.find('span').addClass('hidden');
      $loadingIcon.removeClass('hidden');

      setTimeout(function() {
        $submitButton.css('background', '#3449B7');
        $submitButton.find('span').removeClass('hidden');
        $loadingIcon.addClass('hidden');
        $submitButton.css('cursor', 'pointer');
        // $(this).off('submit').submit();
      }, 10000);
    }
  });
});

function validateForm(form) {
  let isValid = true;
  const inputs = $(form).find('.validate-input');
  inputs.each(function() {
    const input = $(this);
    const errorIcon = input.closest('.relative').find('.icon-error');
    const errorMessage = input.closest('.relative').find('.error-message');
    const label = input.next();

    input.removeClass('error');
    label.removeClass('error');
    errorIcon.addClass('hidden');
    errorMessage.hide();

    if (input.hasClass('email')) {
      if (!validateEmail(input.val())) {
        isValid = false;
        displayError(input, label, errorIcon, errorMessage, "Vui lòng nhập đúng thông tin");
      }
    }

    if (input.hasClass('password')) {
      if (!validatePassword(input.val())) {
        isValid = false;
        displayError(input, label, errorIcon, errorMessage, "Vui lòng nhập đúng thông tin");
      }
    }

    if (input.hasClass('phone')) {
      if (!validatePhone(input.val())) {
        isValid = false;
        displayError(input, label, errorIcon, errorMessage, "Vui lòng nhập đúng thông tin");
      }
    }
  });
  return isValid;
}

function validateEmail(email) {
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  return emailRegex.test(email);
}

function validatePassword(password) {
  return password.length >= 6;
}

function validatePhone(phone) {
  const phoneRegex = /^[0-9]{10}$/;
  return phoneRegex.test(phone);
}

function displayError(input, label, errorIcon, errorMessage, message) {
  input.addClass('error');
  label.addClass('error');
  errorIcon.removeClass('hidden');
  errorMessage.show();
  errorMessage.text(message);
}


$(document).on('click', '.hide-info', function() {
  $(this).closest('.infomation').hide();
});

$(document).ready(function() {
  $('.toggle-password').on('click', function() {
    const $inputGroup = $(this).closest('.input-group');
    const $passwordInput = $inputGroup.find('.password');
    const $eyeIcon = $(this).find('.eye');
    const $eyeHiddenIcon = $(this).find('.eye-hiden');

    if ($passwordInput.attr('type') === 'password') {
      $passwordInput.attr('type', 'text');
      $eyeIcon.addClass('hidden');
      $eyeHiddenIcon.removeClass('hidden');
    } else {
      $passwordInput.attr('type', 'password');
      $eyeIcon.removeClass('hidden');
      $eyeHiddenIcon.addClass('hidden');
    }
  });
});


document.querySelector('.card').addEventListener('click', function() {
  document.querySelector('.overlay').classList.remove('hidden');
  document.querySelector('.card-block').classList.remove('hidden');
  document.body.classList.add('no-scroll');
});

document.querySelector('.close-card').addEventListener('click', function() {
  document.querySelector('.overlay').classList.add('hidden');
  document.querySelector('.card-block').classList.add('hidden');
  document.body.classList.remove('no-scroll');
});

document.querySelector('.overlay').addEventListener('click', function() {
  document.querySelector('.overlay').classList.add('hidden');
  document.querySelector('.card-block').classList.add('hidden');
  document.body.classList.remove('no-scroll');
});



document.addEventListener("DOMContentLoaded", function() {
  const loginBtn = document.getElementById("login-btn");
  const loginModal = document.getElementById("block-modal");
  const loginForm = document.getElementById("login-form");
  const menuLogout = document.getElementById("menu-logout");
  let isLoggedIn = false;
  let hoverTimeout;
  let hideTimeout;

  loginBtn.addEventListener("click", function() {
    if (!isLoggedIn) {
      loginModal.classList.remove("hidden");
    }
  });

  loginForm.addEventListener("submit", function(event) {
    event.preventDefault();
    isLoggedIn = true;
    loginModal.classList.add("hidden");
  });

  loginBtn.addEventListener("mouseenter", function() {
    if (isLoggedIn) {
      clearTimeout(hideTimeout);
      hoverTimeout = setTimeout(function() {
        menuLogout.classList.remove("hidden");
      }, 300);
    }
  });

  loginBtn.addEventListener("mouseleave", function() {
    if (isLoggedIn) {
      clearTimeout(hoverTimeout);
      hideTimeout = setTimeout(function() {
        menuLogout.classList.add("hidden");
      }, 300);
    }
  });

  menuLogout.addEventListener("mouseenter", function() {
    clearTimeout(hideTimeout);
  });

  menuLogout.addEventListener("mouseleave", function() {
    hideTimeout = setTimeout(function() {
      menuLogout.classList.add("hidden");
    }, 300);
  });
});

