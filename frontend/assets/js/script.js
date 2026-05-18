document.addEventListener("DOMContentLoaded", function () {
    const darkModeToggle = document.getElementById('darkModeToggle');
    if (darkModeToggle) {
        if (localStorage.getItem('darkMode') === 'enabled') {
            document.body.classList.add('dark-mode');
            darkModeToggle.checked = true;
        }
        darkModeToggle.addEventListener('change', () => {
            if (darkModeToggle.checked) {
                document.body.classList.add('dark-mode');
                localStorage.setItem('darkMode', 'enabled');
            } else {
                document.body.classList.remove('dark-mode');
                localStorage.setItem('darkMode', null);
            }
        });
    }

    checkAuth();
    loadCartCount();

    if (document.getElementById('products-container')) {
        loadProducts();
    }

    if (document.getElementById('dashboard-content')) {
        loadDashboard();
    }

    if (document.getElementById('cart-container')) {
        loadCart();
    }

    // Forms
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(loginForm);
            const res = await fetch('../backend/auth/login_process.php', { method: 'POST', body: formData });
            const data = await res.json();
            if (data.status === 'success') {
                window.location.href = data.role === 'admin' ? 'dashboard.html' : 'index.html';
            } else {
                showAlert('loginAlert', data.message, 'danger');
            }
        });
    }

    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(registerForm);
            const res = await fetch('../backend/auth/register_process.php', { method: 'POST', body: formData });
            const data = await res.json();
            if (data.status === 'success') {
                showAlert('registerAlert', 'Registration successful! Redirecting...', 'success');
                setTimeout(() => window.location.href = 'login.html', 1500);
            } else {
                showAlert('registerAlert', data.message, 'danger');
            }
        });
    }

    const addProductForm = document.getElementById('addProductForm');
    if (addProductForm) {
        addProductForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(addProductForm);
            const res = await fetch('../backend/product/add_product.php', { method: 'POST', body: formData });
            const data = await res.json();
            if (data.status === 'success') {
                showAlert('productAlert', data.message, 'success');
                setTimeout(() => window.location.href = 'dashboard.html', 1000);
            } else {
                showAlert('productAlert', data.message, 'danger');
            }
        });
    }

    const editProductForm = document.getElementById('editProductForm');
    if (editProductForm) {
        // Pre-fill
        const urlParams = new URLSearchParams(window.location.search);
        document.getElementById('edit-id').value = urlParams.get('id');
        document.getElementById('edit-title').value = urlParams.get('title') || '';
        document.getElementById('edit-desc').value = urlParams.get('desc') || '';
        document.getElementById('edit-price').value = urlParams.get('price') || '';

        editProductForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(editProductForm);
            const res = await fetch('../backend/product/edit_product.php', { method: 'POST', body: formData });
            const data = await res.json();
            if (data.status === 'success') {
                showAlert('productAlert', data.message, 'success');
                setTimeout(() => window.location.href = 'dashboard.html', 1000);
            } else {
                showAlert('productAlert', data.message, 'danger');
            }
        });
    }
});

async function checkAuth() {
    try {
        const res = await fetch('../backend/auth/check_auth.php');
        const data = await res.json();
        const authButtons = document.getElementById('auth-buttons');
        if (!authButtons) return;

        if (data.logged_in) {
            authButtons.innerHTML += `
                <a href="dashboard.html" class="btn btn-outline-success fw-bold">Dashboard</a>
                <button onclick="logout()" class="btn btn-danger fw-bold">Logout</button>
            `;
        } else {
            authButtons.innerHTML += `
                <a href="login.html" class="btn btn-outline-success fw-bold">Login</a>
                <a href="register.html" class="btn btn-success fw-bold">Register</a>
            `;
        }
    } catch (e) {
        console.error("Auth check failed", e);
    }
}

async function logout() {
    await fetch('../backend/auth/logout.php');
    window.location.href = 'index.html';
}

async function loadProducts() {
    const res = await fetch('../backend/product/fetch_products.php');
    const data = await res.json();
    const container = document.getElementById('products-container');
    
    if (data.data.length === 0) {
        container.innerHTML = `<div class="col-12 text-center"><p class="lead">No products available at the moment. Check back soon!</p></div>`;
        return;
    }

    container.innerHTML = data.data.map(p => `
        <div class="col-md-4">
            <div class="card h-100 rounded-4 overflow-hidden border-0 shadow-sm">
                <img src="${p.image_path.startsWith('uploads') ? '../' + p.image_path : p.image_path}" class="card-img-top product-img" alt="${p.title}" onerror="this.src='assets/images/default.jpg'">
                <div class="card-body">
                    <h5 class="card-title fw-bold">${p.title}</h5>
                    <p class="card-text text-muted">${p.description.substring(0, 80)}...</p>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <span class="fs-4 fw-bold text-success">$${parseFloat(p.price).toFixed(2)}</span>
                        <button onclick="addToCart(${p.id})" class="btn btn-outline-success rounded-pill px-3">Add to Cart</button>
                    </div>
                </div>
            </div>
        </div>
    `).join('');
}

async function addToCart(id) {
    const formData = new FormData();
    formData.append('action', 'add');
    formData.append('product_id', id);
    const res = await fetch('../backend/cart/cart_action.php', { method: 'POST', body: formData });
    const data = await res.json();
    if (data.status === 'success') {
        loadCartCount();
    }
}

async function loadCartCount() {
    const res = await fetch('../backend/cart/cart_action.php', {
        method: 'POST',
        body: new URLSearchParams({'action': 'fetch'})
    });
    const data = await res.json();
    const badge = document.getElementById('cart-badge');
    if (badge) {
        if (data.count > 0) {
            badge.textContent = data.count;
            badge.classList.remove('d-none');
        } else {
            badge.classList.add('d-none');
        }
    }
}

async function loadCart() {
    const res = await fetch('../backend/cart/cart_action.php', {
        method: 'POST',
        body: new URLSearchParams({'action': 'fetch'})
    });
    const data = await res.json();
    const container = document.getElementById('cart-container');
    
    if (!data.data || data.data.length === 0) {
        container.innerHTML = `
            <div class="alert alert-info text-center py-4 rounded-4 shadow-sm">
                <h4>Your cart is empty!</h4>
                <p>Looks like you haven't added any fresh items yet.</p>
                <a href="index.html#products" class="btn btn-success fw-bold mt-2">Browse Products</a>
            </div>`;
        return;
    }

    let html = `
        <div class="row">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0 rounded-4 mb-4">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-success">
                                    <tr>
                                        <th class="ps-4">Product</th>
                                        <th>Price</th>
                                        <th>Quantity</th>
                                        <th>Total</th>
                                        <th class="pe-4 text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
    `;

    data.data.forEach(item => {
        html += `
            <tr>
                <td class="ps-4">
                    <div class="d-flex align-items-center">
                        <img src="${item.image_path.startsWith('uploads') ? '../' + item.image_path : item.image_path}" alt="img" width="50" height="50" class="rounded object-fit-cover me-3" onerror="this.src='assets/images/default.jpg'">
                        <span class="fw-semibold">${item.title}</span>
                    </div>
                </td>
                <td>$${parseFloat(item.price).toFixed(2)}</td>
                <td>${item.quantity}</td>
                <td class="fw-bold">$${(item.price * item.quantity).toFixed(2)}</td>
                <td class="pe-4 text-end">
                    <button onclick="removeFromCart(${item.id})" class="btn btn-danger btn-sm rounded-pill px-3">Remove</button>
                </td>
            </tr>
        `;
    });

    html += `
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-4">Order Summary</h4>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Subtotal</span>
                            <span class="fw-semibold">$${parseFloat(data.total).toFixed(2)}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Shipping</span>
                            <span class="text-success fw-semibold">Free</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-4">
                            <span class="fs-5 fw-bold">Total</span>
                            <span class="fs-4 fw-bold text-success">$${parseFloat(data.total).toFixed(2)}</span>
                        </div>
                        <button onclick="alert('Checkout feature coming soon!')" class="btn btn-success w-100 py-2 fw-bold rounded-pill">Proceed to Checkout</button>
                    </div>
                </div>
            </div>
        </div>
    `;
    container.innerHTML = html;
}

async function removeFromCart(id) {
    const formData = new FormData();
    formData.append('action', 'remove');
    formData.append('product_id', id);
    await fetch('../backend/cart/cart_action.php', { method: 'POST', body: formData });
    loadCart();
    loadCartCount();
}

async function loadDashboard() {
    const res = await fetch('../backend/dashboard/dashboard_data.php');
    const result = await res.json();
    
    if (result.status === 'error') {
        window.location.href = 'login.html';
        return;
    }
    
    const is_admin = result.is_admin;
    const data = result.data;
    
    let html = `
        <div class="row mb-4 align-items-center">
            <div class="col">
                <h2 class="fw-bold text-success">Dashboard</h2>
            </div>
            ${is_admin ? `<div class="col-auto"><a href="add.html" class="btn btn-success fw-bold">➕ Add Product</a></div>` : ''}
        </div>
        
        <ul class="nav nav-tabs mb-4" id="myTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active fw-bold" id="products-tab" data-bs-toggle="tab" data-bs-target="#products" type="button" role="tab">Products</button>
            </li>
            ${is_admin ? `
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-bold" id="users-tab" data-bs-toggle="tab" data-bs-target="#users" type="button" role="tab">Users List</button>
            </li>` : ''}
        </ul>
        
        <div class="tab-content" id="myTabContent">
            <div class="tab-pane fade show active" id="products" role="tabpanel">
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle">
                        <thead class="table-success">
                            <tr>
                                <th>Image</th>
                                <th>Title</th>
                                <th>Price</th>
                                <th>Added On</th>
                                ${is_admin ? `<th>Actions</th>` : ''}
                            </tr>
                        </thead>
                        <tbody>
    `;
    
    if(data.products.length > 0) {
        data.products.forEach(p => {
            html += `
                <tr>
                    <td>
                        <img src="${p.image_path.startsWith('uploads') ? '../' + p.image_path : p.image_path}" alt="img" width="60" height="60" class="rounded object-fit-cover" onerror="this.src='assets/images/default.jpg'">
                    </td>
                    <td class="fw-semibold">${p.title}</td>
                    <td class="text-success fw-bold">$${parseFloat(p.price).toFixed(2)}</td>
                    <td>${new Date(p.created_at).toLocaleDateString()}</td>
                    ${is_admin ? `
                    <td>
                        <a href="edit.html?id=${p.id}&title=${encodeURIComponent(p.title)}&desc=${encodeURIComponent(p.description)}&price=${p.price}" class="btn btn-sm btn-primary">Edit</a>
                        <button onclick="deleteProduct(${p.id})" class="btn btn-sm btn-danger">Delete</button>
                    </td>` : ''}
                </tr>
            `;
        });
    } else {
        html += `<tr><td colspan="5" class="text-center py-4">No products found.</td></tr>`;
    }
    
    html += `</tbody></table></div></div>`;
    
    if (is_admin) {
        html += `
            <div class="tab-pane fade" id="users" role="tabpanel">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Registered On</th>
                            </tr>
                        </thead>
                        <tbody>
        `;
        data.users.forEach(u => {
            html += `
                <tr>
                    <td>${u.id}</td>
                    <td class="fw-semibold">${u.name}</td>
                    <td>${u.email}</td>
                    <td><span class="badge ${u.role === 'admin' ? 'bg-danger' : 'bg-primary'}">${u.role.toUpperCase()}</span></td>
                    <td>${new Date(u.created_at).toLocaleDateString()}</td>
                </tr>
            `;
        });
        html += `</tbody></table></div></div>`;
    }
    
    html += `</div>`;
    document.getElementById('dashboard-content').innerHTML = html;
}

async function deleteProduct(id) {
    if(confirm('Are you sure you want to delete this product?')) {
        const formData = new FormData();
        formData.append('id', id);
        const res = await fetch('../backend/product/delete_product.php', { method: 'POST', body: formData });
        const data = await res.json();
        if(data.status === 'success') {
            loadDashboard();
        } else {
            alert(data.message);
        }
    }
}

function showAlert(id, message, type) {
    const el = document.getElementById(id);
    el.className = `alert alert-${type}`;
    el.textContent = message;
}
