// Get all notice cards
const notices = document.querySelectorAll(".notice-card");

// Get all sidebar category items
const categoryListItems = document.querySelectorAll(".category-list li");

// Get dropdown filter (optional sync)
const categoryDropdown = document.getElementById("categoryFilter");

// Function to filter notices by category
function filterByCategory(category) {
    notices.forEach(notice => {
        const noticeCategory = notice.dataset.category.toLowerCase();
        if (category === "all" || noticeCategory === category) {
            notice.style.display = "block";
        } else {
            notice.style.display = "none";
        }
    });
}

// Handle sidebar clicks
categoryListItems.forEach(item => {
    item.addEventListener("click", () => {
        // Remove 'active' from all sidebar items
        categoryListItems.forEach(li => li.classList.remove("active"));

        // Add 'active' to clicked item
        item.classList.add("active");

        // Get the category from data-filter
        const selectedCategory = item.dataset.filter.toLowerCase();

        // Filter the notices
        filterByCategory(selectedCategory);

        // Sync dropdown
        if (categoryDropdown) categoryDropdown.value = selectedCategory;
    });
});

// Optional: Handle dropdown change (sync sidebar)
if (categoryDropdown) {
    categoryDropdown.addEventListener("change", () => {
        const selectedCategory = categoryDropdown.value.toLowerCase();

        // Filter notices
        filterByCategory(selectedCategory);

        // Update sidebar active class
        categoryListItems.forEach(li => {
            if (li.dataset.filter.toLowerCase() === selectedCategory) {
                li.classList.add("active");
            } else {
                li.classList.remove("active");
            }
        });
    });
}
