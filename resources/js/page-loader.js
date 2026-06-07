/**
 * PAGE LOADER - Navigate without full page refresh
 */

class PageLoader {
    constructor() {
        this.isLoading = false;
        this.init();
    }

    init() {
        // Intercept all internal links
        document.addEventListener('click', (e) => {
            const link = e.target.closest('a');
            
            if (!link) return;
            if (link.target === '_blank') return;
            if (link.hasAttribute('download')) return;
            if (link.getAttribute('href')?.startsWith('#')) return;
            if (link.getAttribute('href')?.startsWith('mailto:')) return;
            if (link.getAttribute('href')?.startsWith('tel:')) return;
            if (link.classList.contains('no-ajax')) return;
            
            const href = link.getAttribute('href');
            if (!href || href === '#') return;
            
            // Check if it's an internal link
            const url = new URL(href, window.location.origin);
            if (url.origin !== window.location.origin) return;
            
            // Prevent default and load via AJAX
            e.preventDefault();
            this.loadPage(url.href);
        });

        // Intercept form submissions
        document.addEventListener('submit', (e) => {
            const form = e.target;
            
            // Skip forms that need full page reload
            if (form.target === '_blank') return;
            if (form.classList.contains('no-ajax')) return;
            if (form.method.toUpperCase() === 'GET') return;
            
            // Always skip auth forms to ensure clean session handling
            const action = form.action || '';
            if (action.includes('/login') || 
                action.includes('/logout') || 
                action.includes('/register') ||
                action.includes('/auth/')) {
                return; // Let these submit normally
            }
            
            // Check if form is already submitting (spam prevention)
            if (form.dataset.submitting === 'true') {
                e.preventDefault();
                return;
            }
            
            e.preventDefault();
            form.dataset.submitting = 'true';
            
            this.submitForm(form).finally(() => {
                setTimeout(() => {
                    delete form.dataset.submitting;
                }, 1000);
            });
        });

        // Handle browser back/forward buttons
        window.addEventListener('popstate', (e) => {
            if (e.state && e.state.url) {
                this.loadPage(e.state.url, false);
            } else {
                this.loadPage(window.location.href, false);
            }
        });

        // Store initial state
        history.replaceState({ url: window.location.href }, '', window.location.href);
    }

    async loadPage(url, pushState = true) {
        if (this.isLoading) return;
        
        this.isLoading = true;
        window.loadingBar?.start();
        
        try {
            const response = await fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'text/html',
                },
                credentials: 'same-origin'
            });

            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }

            const html = await response.text();
            this.updatePage(html, url, pushState);
            
        } catch (error) {
            console.error('Page load error:', error);
            window.loadingBar?.error();
            
            // Fallback to normal navigation
            setTimeout(() => {
                window.location.href = url;
            }, 500);
        } finally {
            this.isLoading = false;
        }
    }

    async submitForm(form) {
        if (this.isLoading) return;
        
        this.isLoading = true;
        window.loadingBar?.start();
        
        try {
            const formData = new FormData(form);
            const method = form.method.toUpperCase();
            const action = form.action || window.location.href;
            
            const response = await fetch(action, {
                method: method,
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'text/html',
                },
                credentials: 'same-origin'
            });

            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }

            // Check if response is a redirect
            const finalUrl = response.url;
            const html = await response.text();
            
            this.updatePage(html, finalUrl, true);
            
        } catch (error) {
            console.error('Form submit error:', error);
            window.loadingBar?.error();
            
            // Fallback to normal form submission
            setTimeout(() => {
                form.submit();
            }, 500);
        } finally {
            this.isLoading = false;
        }
    }

    updatePage(html, url, pushState) {
        try {
            // Parse the response
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            
            // Update title
            const newTitle = doc.querySelector('title')?.textContent;
            if (newTitle) {
                document.title = newTitle;
            }

            // Update main content
            const newMain = doc.querySelector('#main-content');
            const currentMain = document.querySelector('#main-content');
            
            if (newMain && currentMain) {
                // Check if Vite assets are loaded properly
                const hasStyles = document.querySelector('link[href*="app.css"]') || 
                                 document.querySelector('style[data-vite-dev-id*="app.css"]');
                
                if (!hasStyles) {
                    // Assets not loaded, do full reload
                    window.location.href = url;
                    return;
                }
                
                currentMain.innerHTML = newMain.innerHTML;
                
                // Re-initialize Alpine components if needed
                if (window.Alpine) {
                    window.Alpine.initTree(currentMain);
                }
                
                // Update entire header to ensure navbar consistency
                const newHeader = doc.querySelector('header');
                const currentHeader = document.querySelector('header');
                if (newHeader && currentHeader) {
                    // Update entire header content
                    currentHeader.innerHTML = newHeader.innerHTML;
                    
                    // Re-initialize Alpine in header
                    if (window.Alpine) {
                        window.Alpine.initTree(currentHeader);
                    }
                    
                    // Re-initialize sidebar controller
                    if (window.initSidebarController) {
                        window.initSidebarController();
                    }
                }
                
                // Update sidebar content
                const newSidebar = doc.querySelector('#sidebar');
                const currentSidebar = document.querySelector('#sidebar');
                if (newSidebar && currentSidebar) {
                    // Save sidebar state
                    const wasOpen = currentSidebar.classList.contains('is-open');
                    
                    // Update sidebar content (keep structure)
                    const newContent = newSidebar.querySelector('.p-4');
                    const currentContent = currentSidebar.querySelector('.p-4');
                    if (newContent && currentContent) {
                        currentContent.innerHTML = newContent.innerHTML;
                    }
                    
                    // Restore sidebar state
                    if (wasOpen) {
                        currentSidebar.classList.add('is-open');
                    }
                }
            } else {
                // Fallback: full page reload to ensure styles are loaded
                window.location.href = url;
                return;
            }

            // Update URL
            if (pushState) {
                history.pushState({ url }, '', url);
            }

            // Scroll to top
            window.scrollTo({ top: 0, behavior: 'smooth' });
            
            // Execute inline scripts in new content
            this.executeScripts(currentMain || document.body);
            
            // Re-initialize file inputs
            this.initFileInputs();
            
            window.loadingBar?.complete();

        } catch (error) {
            console.error('Update page error:', error);
            window.loadingBar?.error();
            // Fallback to full page reload
            window.location.href = url;
        }
    }

    executeScripts(container) {
        const scripts = container.querySelectorAll('script');
        scripts.forEach(oldScript => {
            const newScript = document.createElement('script');
            Array.from(oldScript.attributes).forEach(attr => {
                newScript.setAttribute(attr.name, attr.value);
            });
            newScript.textContent = oldScript.textContent;
            oldScript.parentNode.replaceChild(newScript, oldScript);
        });
    }

    initFileInputs() {
        // Re-initialize file input display handlers
        document.querySelectorAll('input[type="file"]').forEach((input) => {
            // Remove old listener by cloning
            const newInput = input.cloneNode(true);
            input.parentNode.replaceChild(newInput, input);
            
            newInput.addEventListener('change', () => {
                const label = newInput.closest('label');
                if (label && newInput.files.length > 0) {
                    const names = Array.from(newInput.files).map(f => f.name).join(', ');
                    const span = label.querySelector('span:last-child') || label;
                    if (span.tagName === 'SPAN') {
                        span.textContent = names;
                    }
                }
            });
        });
    }
}

// Initialize when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        window.pageLoader = new PageLoader();
    });
} else {
    window.pageLoader = new PageLoader();
}
