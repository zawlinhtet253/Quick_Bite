// Dropdown Toggle
function toggleDropdown() {
    document.getElementById("dropdownMenu").classList.toggle("show");
}

// Menu ပြင်ပကို နှိပ်လိုက်ရင် Dropdown ပိတ်ရန်
window.onclick = function(event) {
    if (!event.target.closest('.user-dropdown')) {
        var dropdowns = document.getElementsByClassName("dropdown-content");
        for (var i = 0; i < dropdowns.length; i++) {
            if (dropdowns[i].classList.contains('show')) {
                dropdowns[i].classList.remove('show');
            }
        }
    }
}

// Smooth Scrolling for Links
document.querySelectorAll('a[href^="#"]').forEach(link => {
    link.addEventListener('click', function(e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({ behavior: 'smooth' });
        }
    });
});

// Quantity Control Logic
document.querySelectorAll('.restaurant-card').forEach(card => {
    const btnDecrease = card.querySelector('.decrease');
    const btnIncrease = card.querySelector('.increase');
    const qtyText = card.querySelector('.quantity');
    const qtyInput = card.querySelector('.qty-input');
    const addToCartBtn = card.querySelector('.add-to-cart-btn');

    // Decrease Button
    if (btnDecrease) {
        btnDecrease.onclick = (e) => {
            e.preventDefault(); // Form submit မဖြစ်အောင်
            e.stopPropagation(); // Card တစ်ခုလုံးကို click တာမျိုး မဖြစ်အောင်
            let val = parseInt(qtyText.innerText);
            if (val > 1) {
                val--;
                qtyText.innerText = val;
                qtyInput.value = val;
            }
        };
    }

    // Increase Button
    if (btnIncrease) {
        btnIncrease.onclick = (e) => {
            e.preventDefault();
            e.stopPropagation();
            let val = parseInt(qtyText.innerText);
            val++;
            qtyText.innerText = val;
            qtyInput.value = val;
        };
    }

    // Add to Cart Button Click
    if (addToCartBtn) {
        addToCartBtn.onclick = (e) => {
            e.stopPropagation(); // Card ရဲ့ general click event နဲ့ မငြိအောင်
        };
    }
});