// Load furniture models from API
async function loadFurnitureModels() {
    try {
        const response = await fetch('api/models.php');
        const data = await response.json();
        
        if (data.success) {
            displayFurnitureModels(data.data);
            displayProducts(data.data);
        }
    } catch (error) {
        console.error('Error loading models:', error);
    }
}

// Display furniture in AR grid
function displayFurnitureModels(models) {
    const grid = document.getElementById('furniture-grid');
    grid.innerHTML = '';
    
    models.forEach(model => {
        const item = document.createElement('div');
        item.className = 'furniture-item';
        item.innerHTML = `
            <div style="font-size: 3rem; margin-bottom: 10px;">${model.category.icon}</div>
            <h3>${model.name}</h3>
            <p>$${model.price}</p>
            <button onclick="selectModel('${model.model_url}')">View in AR</button>
        `;
        grid.appendChild(item);
    });
}

// Display products
function displayProducts(models) {
    const grid = document.getElementById('products-grid');
    grid.innerHTML = '';
    
    models.forEach(model => {
        const item = document.createElement('div');
        item.className = 'product-card';
        item.innerHTML = `
            <div style="font-size: 3rem; margin-bottom: 10px;">${model.category.icon}</div>
            <h3>${model.name}</h3>
            <p>${model.description}</p>
            <p><strong>$${model.price}</strong></p>
            <button onclick="selectModel('${model.model_url}')">View in AR</button>
        `;
        grid.appendChild(item);
    });
}

// AR functionality
let selectedModelUrl = null;

function selectModel(modelUrl) {
    selectedModelUrl = modelUrl;
    alert('Model selected: ' + modelUrl + '\nIn a real app, this would load in the AR viewer');
}

// Initialize camera for AR
async function startCamera() {
    try {
        const stream = await navigator.mediaDevices.getUserMedia({ video: true });
        const video = document.getElementById('camera-preview');
        video.srcObject = stream;
    } catch (error) {
        console.error('Error accessing camera:', error);
        alert('Unable to access camera. Please check permissions.');
    }
}

// Load everything when page loads
document.addEventListener('DOMContentLoaded', function() {
    loadFurnitureModels();
    
    // Start camera when AR section is visible
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                startCamera();
            }
        });
    });
    
    observer.observe(document.getElementById('ar-preview'));
});