/**
 * Skin Diary JavaScript Functions
 */

// Global variables
let currentEntry = null;
let productSuggestions = [];

// Initialize skin diary on page load
document.addEventListener('DOMContentLoaded', function() {
    if (document.querySelector('.diary-container')) {
        initializeSkinDiary();
    }
});

function initializeSkinDiary() {
    // Add event listeners
    initializeEventListeners();
    
    // Load initial data
    loadProfile();
    loadRecentEntries();
}

function initializeEventListeners() {
    // Slider value displays
    document.querySelectorAll('.rating-slider').forEach(slider => {
        const valueDisplay = slider.nextElementSibling?.querySelector('.slider-value');
        if (valueDisplay) {
            slider.addEventListener('input', function() {
                valueDisplay.textContent = this.value;
            });
        }
    });
    
    // Date picker for entries
    const dateInput = document.getElementById('entryDate');
    if (dateInput) {
        dateInput.value = new Date().toISOString().split('T')[0];
    }
}

// API Functions
async function apiRequest(endpoint, data) {
    try {
        const response = await fetch(`../Backend/${endpoint}`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        });
        
        return await response.json();
    } catch (error) {
        console.error(`API Error (${endpoint}):`, error);
        return { success: false, message: 'Network error' };
    }
}

// Profile functions
async function loadProfile() {
    const result = await apiRequest('skin_diary.php', { action: 'get_profile' });
    
    if (result.success && result.profile) {
        updateProfileDisplay(result.profile);
    }
}

function updateProfileDisplay(profile) {
    // Update profile display in UI
    const profileElements = {
        'skin-type': profile.skin_type,
        'concerns': profile.concerns || 'Not specified',
        'allergies': profile.allergies || 'None',
        'goals': profile.skin_goals || 'Not specified'
    };
    
    Object.entries(profileElements).forEach(([id, value]) => {
        const element = document.getElementById(`profile-${id}`);
        if (element) element.textContent = value;
    });
}

// Entry functions
async function loadEntryForDate(date) {
    const result = await apiRequest('skin_diary.php', {
        action: 'get_entry',
        entry_date: date
    });
    
    if (result.success) {
        return result.entry;
    }
    return null;
}

async function saveEntry(entryData) {
    return await apiRequest('skin_diary.php', {
        action: 'save_entry',
        ...entryData
    });
}

// Product search
async function searchProducts(query) {
    if (query.length < 2) return [];
    
    try {
        const response = await fetch(`../Backend/products.php?search=${encodeURIComponent(query)}`);
        return await response.json();
    } catch (error) {
        console.error('Product search error:', error);
        return [];
    }
}

// Image upload (for future enhancement)
function uploadImage(file, type) {
    return new Promise((resolve, reject) => {
        const formData = new FormData();
        formData.append('image', file);
        formData.append('type', type);
        
        fetch('../Backend/upload_image.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                resolve(data.image_url);
            } else {
                reject(data.message);
            }
        })
        .catch(reject);
    });
}

// Utility functions
function formatDate(date) {
    return new Date(date).toLocaleDateString('en-US', {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
}

function getRatingEmoji(rating) {
    if (rating <= 3) return '😊'; // Good
    if (rating <= 7) return '😐'; // Moderate
    return '😔'; // Poor
}

function getRatingClass(rating) {
    if (!rating) return '';
    if (rating <= 3) return 'rating-good';
    if (rating <= 7) return 'rating-moderate';
    return 'rating-poor';
}

// Export for use in HTML files
window.SkinDiary = {
    apiRequest,
    loadProfile,
    loadEntryForDate,
    saveEntry,
    searchProducts,
    formatDate,
    getRatingEmoji,
    getRatingClass
};