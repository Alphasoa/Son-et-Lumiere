const hamburgerButton = document.getElementById('hamburger-button');
const navLinks = document.getElementById('nav-links');

if (hamburgerButton && navLinks) {
  hamburgerButton.addEventListener('click', () => {
    navLinks.classList.toggle('activer');

    if (navLinks.classList.contains('activer')) {
      hamburgerButton.style.color = "#C8B8D8";
    } else {
      hamburgerButton.style.color = "#1B263B";
    }
  });

  document.querySelectorAll('#nav-links a').forEach(link => {
    link.addEventListener('click', () => {
      navLinks.classList.remove('activer');
      hamburgerButton.style.color = "#1B263B";
    });
  });
}

function filter_items(filter_class, item_class) {
  let filter_link = $(`.${filter_class}`);
  let filter_item = $(`.${item_class}`);

  filter_link.click(function () {
    let filter_link_clicked = $(this).data('filter'); // let ajouté

    $(this).addClass('activer');
    $(this).siblings(`.${filter_class}`).removeClass('activer');

    filter_item.each(function () {
      let item_data = $(this).data('item'); // let ajouté aussi

      if (filter_link_clicked === 'all' || item_data.includes(filter_link_clicked)) {
        $(this).fadeIn(); // optionnel
      } else {
        $(this).fadeOut(); // optionnel
      }
    });
  });
}

$(document).ready(function () {
  filter_items('filter', 'card-item');
});


function openLightbox(image) {
  const lightbox = document.getElementById('lightbox');
  const lightboxImg = document.getElementById('lightbox-img');
  lightboxImg.src = image.src; // Définit l'image dans la lightbox
  lightbox.style.display = 'flex'; 
}

function closeLightbox() {
  const lightbox = document.getElementById('lightbox');
  lightbox.style.display = 'none'; 
}

//
document.querySelectorAll('.poster').forEach(img => {
  img.addEventListener('click', () => {
      if (!img.classList.contains('enlarge')) {
          // Agrandir l'image
          img.style.position = 'fixed';
          img.style.top = '50%';
          img.style.left = '50%';
          img.style.transform = 'translate(-50%, -50%)';
          img.style.width = '80%';
          img.style.height = 'auto';
          img.style.zIndex = '1000';
          img.style.transition = '0.3s'; // Animation fluide
          img.classList.add('enlarge');
      } else {
          // Revenir à la taille originale
          img.style.position = 'static';
          img.style.top = 'auto';
          img.style.left = 'auto';
          img.style.transform = 'none';
          img.style.width = 'initial';
          img.style.height = 'initial';
          img.style.zIndex = 'auto';
          img.classList.remove('enlarge');
      }
  });
});


/*

document.addEventListener("contextmenu", event => event.preventDefault());

document.addEventListener("DOMContentLoaded", function() {
  const banner = document.querySelector(".banner");

  if (banner) {
      const images = [
          "./media/photo2022/fond.jpg",
          "./media/photo2022/enfants.jpg",
          "./media/photo2022/bonnets.jpg"
      ];
      
      let index = 0;

      function changeBackground() {
          banner.classList.add("hidden");
          setTimeout(() => {
              banner.style.backgroundImage = `url('${images[index]}')`;
              index = (index + 1) % images.length;
              banner.classList.remove("hidden");
          }, 1000); 
      }

      setInterval(changeBackground, 4000);
  } else {
      console.error("L'élément avec la classe .banner n'existe pas !");
  }
});
*/
