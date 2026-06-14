document.addEventListener("DOMContentLoaded", () => {
  // 1. Event Type: keyup - Logic: Dynamic content update
  const messageInput = document.getElementById("message");
  const charCounter = document.getElementById("charCounter");

  if (messageInput && charCounter) {
    messageInput.addEventListener("keyup", () => {
      charCounter.innerText = `Character count: ${messageInput.value.length}`;
    });
  }

  //Event Type: submit - Logic: Validation rules
  const contactForm = document.getElementById("contactForm");
  if (contactForm) {
    contactForm.addEventListener("submit", function (e) {
      const name = document.getElementById("name").value.trim();
      const email = document.getElementById("email").value.trim();
      const message = document.getElementById("message").value.trim();
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
     

      //validation for name
      if (!/^[a-zA-Z0-9\s]+$/.test(name)) {
        e.preventDefault();
        alert("Please enter a valid name (letters and spaces only).");
        return;
      } else if (name.length < 4) {
        e.preventDefault();
        alert("Please enter your full name (at least 4 characters long).");
        return;
      }
      //validation for email
      if (!emailRegex.test(email)) {
        e.preventDefault();
        alert("Please enter a valid email address.");
        return;
      }
      //validation for message
      if (message.length < 10) {
        e.preventDefault();
        alert("Your message must be at least 10 characters long.");
        return;
      }

      // if  contact form reach here, JS validation passed. 
      // validation for any duplicates database using AJAX (emails)
      e.preventDefault(); // Stop the page from reloading
      $.ajax({
        url: 'php/saveContact.php',
        type: 'POST',
        data: $(this).serialize(),
        success: function(response) {
          alert(response); // Show whatever message PHP sends back
          if (response.includes("successfully")) {
            window.location.href = 'index.html';
          }
        },
        error: function(xhr, status, error) {
          console.error('Error saving contact:', error);
          alert("Something went wrong on the server.", error)
        }
      });
    });
  }

  // Add Product Form Validation
  const form = document.querySelector("form.contact-form");
  // Ensure we don't target the contact form here if they share classes
  if (!form || form.id === "contactForm") return;

  form.addEventListener("submit", function (e) {
    const decorName = document.getElementById("decorName").value.trim();
    const category = document.getElementById("category").value.trim();
    const alt = document.getElementById("alt").value.trim();
    const photo = document.getElementById("photo").files[0];

    // Validation of Decor name
    if (decorName === "") {
      e.preventDefault();
      alert("Please enter a decor name.");
      return;
    } else if (!/^[a-zA-Z0-9\s]+$/.test(decorName)) {
      e.preventDefault();
      alert("Decor name should only contain letters, numbers, and spaces.");
      return;
    } else if (decorName.length < 2) {
      e.preventDefault();
      alert("Decor name must be at least 2 characters long.");
      return; 
    } else if (decorName.length > 20) {
      e.preventDefault();
      alert("Decor name cannot exceed 20 characters.");
      return;
    } 
    
   

    // validation of Category
    if (category === "") {
      e.preventDefault();
      alert("Please select a category.");
      return;
    }

     // validation file upload 
    const allowedTypes = ["image/jpeg", "image/png", "image/jpg"];
    const maxSize = 2 * 1024 * 1024; // 2MB in bytes

    // Check if we are on the Edit page (it has a productID field)
    const isEdit = document.querySelector('input[name="productID"]');

    if (!photo && !isEdit) {
      e.preventDefault();
      alert("Please upload an image.");
      return;
    } else if (photo && !allowedTypes.includes(photo.type)) {
      e.preventDefault();
      alert("Only JPG and PNG images are allowed.");
      return;
    } else if (photo && photo.size > maxSize) {
      e.preventDefault();
      alert("The selected image is too large (max 2MB). Please resize the image or choose a different one.");
      return;
    }
    

    // validation Alt text
    if (alt === "") {
      e.preventDefault();
      alert("Please enter a description for accessibility.");
      return;
    } else if (!/^[a-zA-Z0-9\s.,!?-]+$/.test(alt)) {
      e.preventDefault();
      alert("Description can contain letters, numbers, and basic punctuation.");
      return;
    } else if (alt.length < 2) {
      e.preventDefault();
      alert("Description must be at least 2 characters long.");
      return;
    }
  
   
  });
});



function backToCollections() {
  window.location.href = 'collections.php';
}


function deleteProduct(productID) {
  if (confirm('Are you sure you want to delete this product?')) {
    $.ajax({
      url: 'php/deleteProduct.php',
      type: 'POST',
      data: {productID: productID},
      success: function(response) {
        alert(response);
        window.location.href = 'collections.php';
      },
      error: function(xhr, status, error) {
        console.error('Error deleting product:', error);
        alert('Failed to delete product. Please try again.');
      }
    });
  }
  
}
//displaying all the art
function displayGallery(category) {
  $.ajax({
    url: 'php/getProducts.php',
    type: 'GET',
    data: { category: category },
    dataType: 'json',
    success: function(data) {
      const gallery = $('#gallery');
      gallery.empty();

      if (data.length === 0) {
        gallery.html(`<p>No ${category} pieces found.</p>`);
        return;
      }

      data.forEach(item => {
        const div = `
          <div>
            <div class="art-box">
              <img src="${item.photo}" alt="${item.alt}">
            </div>
            <div class="art-label">${item.decorName}</div>
          </div>
        `;
        gallery.append(div);
      });
    },
    error: function(xhr, status, error) {
      console.error('Error loading gallery:', error);
      $('#gallery').html('<p>Failed to load gallery. Please try again later.</p>');
    }
  });
}




// Text-to-Speech Function
function speakText(elementId) {
  if ('speechSynthesis' in window) {
    const text = document.getElementById(elementId).innerText;
    const utterance = new SpeechSynthesisUtterance(text);
    utterance.rate = 1; // Speed (0.1 to 10)
    utterance.pitch = 1; // Pitch (0 to 2)
    window.speechSynthesis.speak(utterance);
  } else {
    alert("Sorry, your browser does not support text-to-speech.");
  }
}
