/**
 * LOADING BAR - Visual feedback for page transitions
 */

class LoadingBar {
    constructor() {
        this.bar = null;
        this.animationFrame = null;
        this.progress = 0;
        this.isRunning = false;
        this.init();
    }

    init() {
        // Create loading bar element
        this.bar = document.createElement('div');
        this.bar.className = 'loading-bar';
        this.bar.style.cssText = `
            position: fixed;
            top: 0;
            left: 0;
            width: 0%;
            height: 3px;
            background: linear-gradient(90deg, #cbb9a4, #a89274);
            z-index: 9999;
            transition: width 0.3s ease, opacity 0.3s ease;
            box-shadow: 0 0 10px rgba(203, 185, 164, 0.5);
            opacity: 0;
        `;
        document.body.appendChild(this.bar);
    }

    start() {
        if (this.isRunning) return;
        
        this.isRunning = true;
        this.progress = 0;
        this.bar.style.width = '0%';
        this.bar.style.opacity = '1';
        
        // Animate to 90% over time
        this.animate();
    }

    animate() {
        if (!this.isRunning) return;
        
        // Slow down as we approach 90%
        const increment = (90 - this.progress) / 100;
        this.progress += increment;
        
        if (this.progress < 90) {
            this.bar.style.width = this.progress + '%';
            this.animationFrame = requestAnimationFrame(() => this.animate());
        }
    }

    complete() {
        if (this.animationFrame) {
            cancelAnimationFrame(this.animationFrame);
        }
        
        this.isRunning = false;
        this.progress = 100;
        this.bar.style.width = '100%';
        
        // Fade out after completion
        setTimeout(() => {
            this.bar.style.opacity = '0';
            setTimeout(() => {
                this.bar.style.width = '0%';
            }, 300);
        }, 200);
    }

    error() {
        if (this.animationFrame) {
            cancelAnimationFrame(this.animationFrame);
        }
        
        this.isRunning = false;
        this.bar.style.background = 'linear-gradient(90deg, #c47070, #a85555)';
        this.bar.style.width = '100%';
        
        // Fade out after error
        setTimeout(() => {
            this.bar.style.opacity = '0';
            setTimeout(() => {
                this.bar.style.width = '0%';
                this.bar.style.background = 'linear-gradient(90deg, #cbb9a4, #a89274)';
            }, 300);
        }, 500);
    }

    reset() {
        if (this.animationFrame) {
            cancelAnimationFrame(this.animationFrame);
        }
        
        this.isRunning = false;
        this.progress = 0;
        this.bar.style.width = '0%';
        this.bar.style.opacity = '0';
    }
}

// Initialize loading bar when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        window.loadingBar = new LoadingBar();
    });
} else {
    window.loadingBar = new LoadingBar();
}
