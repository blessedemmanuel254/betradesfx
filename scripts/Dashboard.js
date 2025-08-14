let sidebarOpen = false;
const sidebar = document.getElementById('sidebar');

function toggleDashboardSmartSidebar() {
  const cart = document.getElementById('sidebar');
  const overlay = document.getElementById('overlayDash');
  cart.classList.toggle('active');
  overlay.classList.toggle('active');
}

function togglePopupConfirmationSlide() {
  const cart = document.getElementById('popUpDiv');
  const overlay = document.getElementById('overlayPopUp');
  cart.classList.toggle('active');
  overlay.classList.toggle('active');
}

//Copy and Share affiliate link
function copyLink() {
  const link = document.querySelector('.loweraffiliateLink').innerText;
  const linkbtnText = document.getElementById('linkbtn');
  const referralText = "<?php echo $referralLink; ?>";
  navigator.clipboard.writeText(referralText).then(() => {
    linkbtnText.innerHTML = 'Copied';
    setTimeout(function() {
      linkbtnText.innerHTML = 'Copy&nbsp;Link';
    }, 3000); // 3000ms = 3 seconds
    showLinkPopupMessage();
  }).catch(err => {
      console.error('Error copying link: ', err);
  });
}

//Copy and Share affiliate code
function copyCode() {
  const code = document.querySelector('.referral_code').innerText;
  const codebtnText = document.getElementById('codeButton-copy');
  navigator.clipboard.writeText(code).then(() => {
    codebtnText.innerHTML = 'Copied';
    setTimeout(function() {
      codebtnText.innerHTML = 'Copy&nbsp;Code';
    }, 3000); // 3000ms = 3 seconds
    showCodePopupMessage();
  }).catch(err => {
      console.error('Error copying code: ', err);
  });
}

//Free course js
function selectVideo(lesson) {
  const videoContainer = document.getElementById('video-container');
  let videoURL = "";
  if (lesson === 'Lesson 1') {
    videoURL = "https://www.youtube.com/embed/nkvmCb-M6A8";
  } else if(lesson === 'Lesson 2') {
    videoURL = "https://www.youtube.com/embed/DIVnb9kDLVc";
  } else if(lesson === 'Lesson 3') {
    videoURL = "https://www.youtube.com/embed/jHtaZMe1eVU";
  } else if(lesson === 'Lesson 4') {
    videoURL = "https://www.youtube.com/embed/Cv1JII0vjZ4";
  } else if(lesson === 'Lesson 5') {
    videoURL = "https://www.youtube.com/embed/qvhX7cNjJwc";
  } else if(lesson === 'Lesson 6') {
    videoURL = "https://www.youtube.com/embed/z6uIN6Vaz8o";
  } else if(lesson === 'Lesson 7') {
    videoURL = "https://www.youtube.com/embed/Ax3F0mEoqXo";
  } else if(lesson === 'Lesson 8') {
    videoURL = "https://www.youtube.com/embed/GelpCxmTNes";
  }

  videoContainer.innerHTML = `<iframe width="560" height="500" src="${videoURL}" frameborder="0" allowfullscreen></iframe>`;
}

// Pop ups Js
function showPopupMessage() {
  const popup = document.getElementById("popupMessage");
  popup.style.display = "flex";
  setTimeout(function() {
      popup.style.display = "none";
  }, 3000); // 3000ms = 3 seconds
}

function showCodePopupMessage() {
  const popup = document.getElementById("codeCopyPopupMessage");
  popup.style.display = "flex";
  setTimeout(function() {
      popup.style.display = "none";
  }, 3000); // 3000ms = 3 seconds
}

function showLinkPopupMessage() {
  const popup = document.getElementById("linkCopyPopupMessage");
  popup.style.display = "flex";
  setTimeout(function() {
      popup.style.display = "none";
  }, 3000); // 3000ms = 3 seconds
}

function showDuplicatePopupMessage() {
  const popup = document.getElementById("duplicatePopupMessage");
  popup.style.display = "flex";
  setTimeout(function() {
      popup.style.display = "none";
  }, 3000); // 3000ms = 3 seconds
}

function confirmDelete() {
  return confirm('Are you sure you want to delete this user?');
}

function toggleActivation(userId) {
  $.ajax({
      url: 'updateActivationStatus.php',
      type: 'POST',
      data: { user_id: userId },
      success: function(response) {
          if (response === 'success') {
              let statusElement = $(`p.status[data-userid="${userId}"]`);
              let actionElement = $(`p.action_btn[data-userid="${userId}"]`);

              // Toggle the class and text
              if (statusElement.hasClass('inactive')) {
                  statusElement.removeClass('inactive').addClass('active').text('Active');
                  actionElement.removeClass('activate').addClass('deactivate').text('Deactivate');
              } else {
                  statusElement.removeClass('active').addClass('inactive').text('Inactive');
                  actionElement.removeClass('deactivate').addClass('activate').text('Activate');
              }
          } else {
              alert('Failed to update activation status.');
          }
      }
  });
}