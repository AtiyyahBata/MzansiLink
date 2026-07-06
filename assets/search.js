// Wait until the page is fully loaded
document.addEventListener("DOMContentLoaded", function () {

    // Get the search input field
    let searchInput = document.getElementById("search");

    // Run search whenever the user types
    searchInput.addEventListener("keyup", function () {

        // Convert search text to lowercase for easier matching
        let searchValue = searchInput.value.toLowerCase();

        // Get all product cards on the page
        let products = document.querySelectorAll(".product-card");

        products.forEach(function (product) {

            // Get the product title and convert to lowercase
            let title = product.querySelector(".product-title").textContent.toLowerCase();

            // Show matching products and hide non-matching products
            if (title.includes(searchValue)) {
                product.style.display = "block";
            } else {
                product.style.display = "none";
            }

        });

    });

});