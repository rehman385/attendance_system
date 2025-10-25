</div> <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        particlesJS('particles-js', {
            particles: {
                number: { value: 80, density: { enable: true, value_area: 800 } },
                color: { value: '#ffffff' },
                shape: { type: 'circle' },
                opacity: { value: 0.5, random: true },
                size: { value: 3, random: true },
                move: { enable: true, speed: 3, direction: 'none', random: true }
            },
            interactivity: {
                events: { onhover: { enable: true, mode: 'repulse' } }
            }
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // particlesJS(...) configuration
    </script>

    <script>
        // Add event listener to all elements with the class 'delete-link'
        document.querySelectorAll('.delete-link').forEach(link => {
            link.addEventListener('click', function(event) {
                // Prevent the link from navigating immediately
                event.preventDefault();

                // Get the URL to navigate to from the link's href attribute
                const deleteUrl = this.href;
                // Get the item name from the data-item-name attribute (optional, for better message)
                const itemName = this.getAttribute('data-item-name') || 'this item';

                // Show confirmation dialog (using browser's confirm for simplicity)
                if (confirm(`Are you sure you want to delete ${itemName}? This action cannot be undone.`)) {
                    // If confirmed, navigate to the delete URL
                    window.location.href = deleteUrl;
                }
                // If cancelled, do nothing
            });
        });
    </script>
    </body>
</html>
</body>
</html>