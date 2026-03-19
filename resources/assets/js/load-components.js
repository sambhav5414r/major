// Enhanced component loader with retry and error handling
(function() {
    'use strict';
    
    function loadComponent(containerId, filePath, retries = 3) {
        const container = document.getElementById(containerId);
        if (!container) {
            console.error(`Container ${containerId} not found`);
            return;
        }
        
        function attemptLoad(attempt) {
            fetch(filePath)
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                    }
                    return response.text();
                })
                .then(html => {
                    container.innerHTML = html;
                    // Dispatch custom event for component loaded
                    const event = new CustomEvent('componentLoaded', {
                        detail: { component: containerId, file: filePath }
                    });
                    document.dispatchEvent(event);
                })
                .catch(error => {
                    console.error(`Error loading ${filePath} (attempt ${attempt}):`, error);
                    if (attempt < retries) {
                        setTimeout(() => attemptLoad(attempt + 1), 1000 * attempt);
                    } else {
                        container.innerHTML = `
                            <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4">
                                <p class="text-yellow-700 text-sm">
                                    <strong>Warning:</strong> Could not load ${filePath}. 
                                    Please ensure you're running this on a web server (not file://).
                                </p>
                            </div>
                        `;
                    }
                });
        }
        
        attemptLoad(1);
    }
    
    // Load components when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function() {
            loadComponent('header-container', 'components/header.html');
            loadComponent('footer-container', 'components/footer.html');
        });
    } else {
        loadComponent('header-container', 'components/header.html');
        loadComponent('footer-container', 'components/footer.html');
    }
})();

