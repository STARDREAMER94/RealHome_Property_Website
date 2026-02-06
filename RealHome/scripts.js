/*document.getElementById('search-form').addEventListener('submit', function(event) {
    event.preventDefault();
    const location = document.getElementById('location').value;
    const price = document.getElementById('price').value;
    window.location.href = `listings.html?location=${encodeURIComponent(location)}&price=${encodeURIComponent(price)}`;
});*/

// Sample property listings
const listings = [
    { id: 1, location: "New York", price: 850000, description: "2-bedroom apartment" },
    { id: 2, location: "Los Angeles", price: 600000, description: "3-bedroom house" },
    { id: 3, location: "Chicago", price: 300000, description: "1-bedroom condo" },
    { id: 4, location: "New York", price: 1200000, description: "Luxury penthouse" },
    { id: 5, location: "San Francisco", price: 950000, description: "2-bedroom flat" }
];

// Function to filter listings
function filterListings(event) {
    event.preventDefault(); // Prevent page refresh

    const locationInput = document.getElementById("location").value.toLowerCase();
    const priceInput = document.getElementById("price").value;

    const filteredListings = listings.filter(listing => {
        const isLocationMatch = listing.location.toLowerCase().includes(locationInput);
        const isPriceMatch = priceInput ? listing.price <= priceInput : true;
        return isLocationMatch && isPriceMatch;
    });

    window.location.href = `listings.php?location=${encodeURIComponent(location)}&price=${encodeURIComponent(price)}`;
    
    displayResults(filteredListings);
}

// Function to display results
function displayResults(listings) {
    const resultsDiv = document.getElementById("results");
    resultsDiv.innerHTML = "";

    if (listings.length === 0) {
        resultsDiv.innerHTML = "<p>No listings found.</p>";
        return;
    }

    listings.forEach(listing => {
        const listingDiv = document.createElement("div");
        listingDiv.className = "listing";
        listingDiv.innerHTML = `<strong>${listing.location}</strong> - $${listing.price}<br>${listing.description}`;
        resultsDiv.appendChild(listingDiv);
    });
}

// Event listener for form submission
document.getElementById("search-form").addEventListener("submit", filterListings);
