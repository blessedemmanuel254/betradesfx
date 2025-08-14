// Loader
window.addEventListener("load", () => {
  const loader = document.querySelector(".loader");

  loader.classList.add("loaderSpinner");
  loader.addEventListener("transitionend", () => {
    document.body.removeChild("loader");
  })
})

// Main menu Js
let mainCheck = false;
const mainMenuBar = document.getElementById('rootMain');

function toggleMainMenu() {
  const mainMenuBar = document.getElementById('rootMain');
  const overlay = document.getElementById('overlay');
  mainMenuBar.classList.toggle('active');
  overlay.classList.toggle('active');
}

// Contact Us Js
function sendEmail() {
  Email.send({
    Host : "smtp.gmail.com",
    Username : "emmanueltindi23@gmail.com",
    Password : "7EE04D5B2203F93044CB85AFADF275D03A32",
    To : 'emmanueltindi23@gmail.com',
    From : "emmanueltindi23@gmail.com",
    Subject : "New Contact from Enquiry",
    Body : "Name:" + document.getElementById("firstname").value + document.getElementById("lastname").value + 
    "<br> Email:" + document.getElementById("email").value + 
    "<br> Phone:" + document.getElementById("phonenuber").value + 
    "<br> Message:" + document.getElementById("message").value,
}).then(
  message => alert(message)
);
}

// Cart Js
function toggleCarttSidebar() {
  const cart = document.getElementById('cartRoot');
  const overlay = document.getElementById('overlay1');
  cart.classList.toggle('active');
  overlay.classList.toggle('active');
}

let totalCost = 0;

function updateLocalStorage() {
  const cartItems = document.querySelectorAll('.cartItemMainItem');
  const cartData = [];

  // Store cart items in localStorage
  cartItems.forEach(item => {
    const itemData = {
      price: item.dataset.price,
      content: item.innerHTML
    };
    cartData.push(itemData);
  });

  localStorage.setItem('cart', JSON.stringify(cartData));
  localStorage.setItem('totalCost', totalCost);

  // Store the cart count in localStorage
  localStorage.setItem('cartCount', cartItems.length);

  // Handle empty cart state
  const cartEmpty = document.getElementById('js-emptyCart');
  if (cartItems.length === 0) {
    cartEmpty.style.display = 'inline-block';
  }
}

function loadCartFromLocalStorage() {
  const cartData = JSON.parse(localStorage.getItem('cart'));
  const savedTotalCost = localStorage.getItem('totalCost');
  const savedCartCount = localStorage.getItem('cartCount');

  const cartEmpty = document.getElementById('js-emptyCart');
  const itemAdded = document.getElementById('cartItem');
  const cartCount = document.getElementById('cartCount');
  const total = document.getElementById('total');

  // Load cart data if available
  if (cartData && savedTotalCost && cartData.length > 0) {
    cartEmpty.style.display = 'none';
    itemAdded.style.display = 'flex';

    let itemCount = cartData.length;
    cartCount.innerHTML = itemCount >= 9 ? '9+' : itemCount;

    // Apply padding and font size adjustment based on cart count
    if (itemCount >= 9) {
      cartCount.style.padding = 'clamp(3px, .2vw, .2vw)';
      cartCount.style.fontSize = 'clamp(14px, 1.1vw, 1.1vw)';
    } else {
      cartCount.style.padding = '0 clamp(5px, .35vw, .35vw)';
      cartCount.style.fontSize = 'clamp(17px, 1.25vw, 1.25vw)';
    }

    // Load items into cart
    cartData.forEach(itemData => {
      itemAdded.innerHTML += 
        `<div class="cartItemMainItem" data-price="${itemData.price}">
          ${itemData.content}
        </div>`;
    });

    totalCost = parseFloat(savedTotalCost);
    total.innerHTML = `<strong>$${totalCost}</strong>`;
  } else {
    cartEmpty.style.display = 'inline-block';  // Show empty message if no items
    itemAdded.style.display = 'none';
  }
}

function addItemToCart(itemNo) {
  const cartEmpty = document.getElementById('js-emptyCart');
  const itemAdded = document.getElementById('cartItem');
  const cartCount = document.getElementById('cartCount');
  const total = document.getElementById('total');
  toggleCarttSidebar();

  let itemhtml = '';
  let itemPrice = 0;

  // Define items and add them to the cart
  if (itemNo === 'item1') {
    cartEmpty.style.display = 'none';
    itemAdded.style.display = 'flex';
    itemPrice = 40;
    itemhtml = 
      `<div class="cartItemMainItem" data-price="40">
        <img src="images/betradeslogo.jpg" alt="Course plan">
        <div class="cartDescPrice">
          <span>1 MONTH PLAN</span>
          <p>$40</p>
        </div>
        <i class='fa-solid fa-trash' onclick="removeItemFromCart(this, 40)"></i>
      </div>`;
  } else if (itemNo === 'item2') {
    cartEmpty.style.display = 'none';
    itemAdded.style.display = 'flex';
    itemPrice = 71;
    itemhtml = 
      `<div class="cartItemMainItem" data-price="71">
        <img src="images/betradeslogo.jpg" alt="Course plan">
        <div class="cartDescPrice">
          <span>3 MONTHS PLAN</span>
          <p>$71</p>
        </div>
        <i class='fa-solid fa-trash' onclick="removeItemFromCart(this, 71)"></i>
      </div>`;
  } else if (itemNo === 'item3') {
    cartEmpty.style.display = 'none';
    itemAdded.style.display = 'flex';
    itemPrice = 148;
    itemhtml = 
      `<div class="cartItemMainItem" data-price="148">
        <img src="images/betradeslogo.jpg" alt="Course plan">
        <div class="cartDescPrice">
          <span>6 MONTHS PLAN</span>
          <p>$148</p>
        </div>
        <i class='fa-solid fa-trash' onclick="removeItemFromCart(this, 148)"></i>
      </div>`;
  } else if (itemNo === 'item4') {
    cartEmpty.style.display = 'none';
    itemAdded.style.display = 'flex';
    itemPrice = 254;
    itemhtml = 
      `<div class="cartItemMainItem" data-price="254">
        <img src="images/betradeslogo.jpg" alt="Course plan">
        <div class="cartDescPrice">
          <span>1 YEAR PLAN</span>
          <p>$254</p>
        </div>
        <i class='fa-solid fa-trash' onclick="removeItemFromCart(this, 254)"></i>
      </div>`;
  }

  if (itemhtml) {
    itemAdded.innerHTML += itemhtml;
    totalCost += itemPrice;
    total.innerHTML = `<strong>$${totalCost}</strong>`;

    // Update cart count
    let itemCount = parseInt(localStorage.getItem('cartCount') || cartCount.innerHTML);
    itemCount++;
    cartCount.innerHTML = itemCount >= 9 ? '9+' : itemCount;

    // Apply padding and font size adjustment
    if (itemCount >= 9) {
      cartCount.style.padding = 'clamp(3px, .2vw, .2vw)';
      cartCount.style.fontSize = 'clamp(14px, 1.1vw, 1.1vw)';
    } else {
      cartCount.style.padding = '0 clamp(5px, .35vw, .35vw)';
      cartCount.style.fontSize = 'clamp(17px, 1.25vw, 1.25vw)';
    }

    localStorage.setItem('cartCount', itemCount);

    updateLocalStorage();
  }
}

function removeItemFromCart(element, price) {
  const cartItem = element.closest('.cartItemMainItem');
  cartItem.remove();

  const cartCount = document.getElementById('cartCount');
  const total = document.getElementById('total');

  let itemCount = parseInt(localStorage.getItem('cartCount') || cartCount.innerHTML);
  itemCount--;
  
  cartCount.innerHTML = itemCount >= 9 ? '9+' : itemCount;

  // Apply padding and font size adjustment
  if (itemCount >= 9) {
    cartCount.style.padding = 'clamp(3px, .2vw, .2vw)';
    cartCount.style.fontSize = 'clamp(14px, 1.1vw, 1.1vw)';
  } else {
    cartCount.style.padding = '0 clamp(5px, .35vw, .35vw)';
    cartCount.style.fontSize = 'clamp(17px, 1.25vw, 1.25vw)';
  }

  localStorage.setItem('cartCount', itemCount);

  totalCost -= price;
  total.innerHTML = `<strong>$${totalCost}</strong>`;

  const cartItems = document.querySelectorAll('.cartItemMainItem');
  const cartEmpty = document.getElementById('js-emptyCart');
  const itemAdded = document.getElementById('cartItem');
  
  if (cartItems.length === 0) {
    cartEmpty.style.display = 'inline-block';
    itemAdded.style.display = 'none';
    total.innerHTML = `<strong>$0</strong>`;
    totalCost = 0;
  }

  updateLocalStorage();
}

// Load the cart from localStorage when the page loads
document.addEventListener('DOMContentLoaded', loadCartFromLocalStorage);


// Login & SignUp Js
function togglePasswordVisibility() {
  const passwordInput = document.getElementById("password");
  const toggleIcon = document.getElementById("eye-icon");

  if (passwordInput.type === "password") {
      passwordInput.type = "text";
      toggleIcon.classList.remove("fa-eye");
      toggleIcon.classList.add("fa-eye-slash");
  } else {
      passwordInput.type = "password";
      toggleIcon.classList.remove("fa-eye-slash");
      toggleIcon.classList.add("fa-eye");
  }
}

function togglePasswordVisibility2() {
  const passwordInput2 = document.getElementById("password2");

  const toggleIcon2 = document.getElementById("eye-icon2");

  if (passwordInput2.type === "password") {
    passwordInput2.type = "text";
    toggleIcon2.classList.remove("fa-eye");
    toggleIcon2.classList.add("fa-eye-slash");
} else {
    passwordInput2.type = "password";
    toggleIcon2.classList.remove("fa-eye-slash");
    toggleIcon2.classList.add("fa-eye");
}
}

let slideIndex = 0;
showSlides();

function showSlides() {
  const slides = document.querySelector(".slides");
  slideIndex++;
  slides.style.transform = `translateX(-${(slideIndex % slides.children.length) * 100}%)`;
  setTimeout(showSlides, 2000);
}

function plusSlides(n) {
  const slides = document.querySelector(".slides");
  slideIndex += n;
  slides.style.transform = `translateX(-${(slideIndex % slides.children.length) * 100}%)`;
}

// faqs js
function toggleAnswer(question) {
  const answer = question.nextElementSibling;
  const arrow = question.querySelector('.arrow');
  if (answer.style.maxHeight) {
    answer.style.maxHeight = null;
    arrow.classList.remove('up');
  } else {
    answer.style.maxHeight = answer.scrollHeight + 'px';
    arrow.classList.add('up');
  }
}

// Pop ups Js
function showPopupMessage() {
  var popup = document.getElementById("popupMessage");
  popup.style.display = "flex";
  setTimeout(function() {
      popup.style.display = "none";
  }, 3000); // 3000ms = 3 seconds
}

function showDuplicatePopupMessage() {
  var popup = document.getElementById("duplicatePopupMessage");
  popup.style.display = "flex";
  setTimeout(function() {
      popup.style.display = "none";
  }, 3000); // 3000ms = 3 seconds
}