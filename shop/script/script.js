document.addEventListener('DOMContentLoaded', function() {
    var cartToggle = document.getElementById('cart-toggle');
    var cartPanel  = document.getElementById('cart-panel');
    var closeCart  = document.getElementById('close-cart');

    cartToggle.addEventListener('click', function(e) {
        e.preventDefault();
        cartPanel.classList.add('open');
    });
    closeCart.addEventListener('click', function() {
        cartPanel.classList.remove('open');
    });
});
document.addEventListener('DOMContentLoaded', function() {
    var cartToggle = document.getElementById('cart-toggle');
    var cartPanel  = document.getElementById('cart-panel');
    var closeCart  = document.getElementById('close-cart');

    // Načti stav otevření z localStorage
    if (localStorage.getItem('cartOpen') === '1') {
        cartPanel.classList.add('open');
    }

    cartToggle.addEventListener('click', function(e) {
        e.preventDefault();
        cartPanel.classList.add('open');
        localStorage.setItem('cartOpen', '1');
    });
    closeCart.addEventListener('click', function() {
        cartPanel.classList.remove('open');
        localStorage.setItem('cartOpen', '0');
    });
});
document.addEventListener('DOMContentLoaded', function() {
    var filterLinks = document.querySelectorAll('.filter-link');
    var productCards = document.querySelectorAll('.product-card');

    filterLinks.forEach(function(link) {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            var filter = this.getAttribute('data-filter');
            productCards.forEach(function(card) {
                var title = card.querySelector('.product-title').textContent.trim();
                if (title === filter) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });
});
if (filter === '*' || !filter) {
    productCards.forEach(function(card) {
        card.style.display = '';
    });
} else {
    productCards.forEach(function(card) {
        var title = card.querySelector('.product-title').textContent.trim();
        if (title === filter) {
            card.style.display = '';
        } else {
            card.style.display = 'none';
        }
    });
}
