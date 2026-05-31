<script>
    const container = document.getElementById("productContainer");
    const categoryBtns = document.querySelectorAll(".category-btn");

    // Function to fetch products from backend
    async function fetchProducts(category = "all") {
        try {
            const response = await fetch(`recommendations_backend.php?action=get_products&category=${category}`);
            const result = await response.json();
            
            if (result.success) {
                displayProducts(result.data);
            } else {
                container.innerHTML = `<div class="col-12 text-center"><p>Error loading products: ${result.message}</p></div>`;
            }
        } catch (error) {
            console.error('Error fetching products:', error);
            container.innerHTML = `<div class="col-12 text-center"><p>Error loading products. Please try again.</p></div>`;
        }
    }

    // Function to display products
    function displayProducts(products) {
        container.innerHTML = "";
        
        if (products.length === 0) {
            container.innerHTML = `<div class="col-12 text-center"><p>No products found in this category.</p></div>`;
            return;
        }

        products.forEach(product => {
            const productHTML = `
                <div class="col-md-4 col-sm-6">
                    <div class="product-card">
                        <img src="${product.image}" alt="${product.name}" onerror="this.src='../assets/images/placeholder.jpg'">
                        <h4>${product.name}</h4>
                        <p>${product.description}</p>
                        <button class="btn btn-outline-primary btn-sm mt-2" onclick="saveProduct(${product.id}, '${product.name}', '${product.category}')">
                            Save Product
                        </button>
                    </div>
                </div>
            `;
            container.innerHTML += productHTML;
        });
    }

    // Function to save product
    async function saveProduct(productId, productName, category) {
        try {
            const response = await fetch('recommendations_backend.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'save_product',
                    product_id: productId,
                    product_name: productName,
                    category: category
                })
            });
            
            const result = await response.json();
            if (result.success) {
                alert(`Product ${result.action} successfully!`);
            } else {
                alert('Error saving product: ' + result.message);
            }
        } catch (error) {
            console.error('Error saving product:', error);
            alert('Error saving product. Please try again.');
        }
    }

    // Function to track product view
    async function trackProductView(productId, productName, category) {
        try {
            await fetch('recommendations_backend.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'track_view',
                    product_id: productId,
                    product_name: productName,
                    category: category
                })
            });
        } catch (error) {
            console.error('Error tracking view:', error);
        }
    }

    // Add event listeners to category buttons
    categoryBtns.forEach(btn => {
        btn.addEventListener("click", () => {
            categoryBtns.forEach(b => b.classList.remove("active"));
            btn.classList.add("active");
            const category = btn.getAttribute("data-category");
            fetchProducts(category);
            container.scrollTop = 0; 
        });
    });

    // Initialize with all products
    fetchProducts();

    // Logout function
    function logout() {
        window.location.href = "login_signup.php";
    }
</script>