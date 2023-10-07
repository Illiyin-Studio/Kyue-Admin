/**
 * Account Settings - Account
 */

'use strict';

document.addEventListener('DOMContentLoaded', function (e) {
  (function () {
    const deactivateAcc = document.querySelector('#formAccountDeactivation');

    console.log("2222222222");

    // Update/reset categories image 
    let categoriesImg = document.getElementById('categoriesIconModal');
    const categoriesInput = document.querySelector('.categories-file-input'),
    resetCategoriesInput = document.querySelector('.categories-image-reset');
    const savedImage = categoriesImg.src;
    console.log(categoriesImg); 
    
    if (categoriesImg) {
      const resetImage = categoriesImg.src;
      categoriesInput.onchange = () => {
        if (categoriesInput.files[0]) {
          console.log(categoriesInput.files[0]);
          categoriesImg.src = window.URL.createObjectURL(categoriesInput.files[0]);
        } else {
          "failed";
        }
      };
      resetCategoriesInput.onclick = () => {
        categoriesInput.value = '';
        categoriesImg.src = savedImage;
      };
    }


  })();
});


