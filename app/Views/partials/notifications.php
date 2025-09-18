<?php
// Enhanced Notification component for success/error messages
if (session_status() === PHP_SESSION_NONE) session_start();
?>

<!-- Toast Notification Container -->
<div id="toast-container" class="fixed top-4 right-4 z-50 space-y-4 max-w-sm w-full px-4 sm:px-0 sm:max-w-sm sm:right-4"></div>

<!-- Toast Notification Styles & Script -->
<style>
.toast {
    transform: translateX(100%);
    opacity: 0;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    width: 100%;
    max-width: 384px;
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
}

/* Responsive positioning */
@media (max-width: 640px) {
    #toast-container {
        right: 1rem !important;
        left: 1rem !important;
        max-width: none !important;
    }
    
    .toast {
        width: 100% !important;
        max-width: none !important;
    }
}

.toast.show {
    transform: translateX(0);
    opacity: 1;
    animation: bounce-in 0.6s cubic-bezier(0.68, -0.55, 0.265, 1.55);
}

.toast.hide {
    transform: translateX(100%);
    opacity: 0;
    animation: slide-out 0.3s ease-in;
}

@keyframes bounce-in {
    0% { transform: translateX(100%) scale(0.3); opacity: 0; }
    50% { transform: translateX(-10px) scale(1.05); }
    70% { transform: translateX(10px) scale(0.95); }
    100% { transform: translateX(0) scale(1); opacity: 1; }
}

@keyframes slide-out {
    from { transform: translateX(0) scale(1); opacity: 1; }
    to { transform: translateX(100%) scale(0.8); opacity: 0; }
}

@keyframes pulse-success {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.2); }
}

@keyframes progress-shrink {
    from { width: 100%; }
    to { width: 0%; }
}

.pulse-success {
    animation: pulse-success 0.8s ease-in-out;
}

.toast-success {
    border-left: 4px solid #10B981;
}

.toast-error {
    border-left: 4px solid #EF4444;
}

.progress-bar {
    transition: width 0.1s linear;
}

.toast:hover .progress-bar {
    animation-play-state: paused;
}
</style>

<script>
// Sound effects (optional - using Web Audio API)
function playNotificationSound(type = 'success') {
    try {
        const audioContext = new (window.AudioContext || window.webkitAudioContext)();
        const oscillator = audioContext.createOscillator();
        const gainNode = audioContext.createGain();
        
        oscillator.connect(gainNode);
        gainNode.connect(audioContext.destination);
        
        if (type === 'success') {
            // Pleasant success sound (C major chord)
            oscillator.frequency.setValueAtTime(523.25, audioContext.currentTime); // C5
            oscillator.frequency.setValueAtTime(659.25, audioContext.currentTime + 0.1); // E5
            oscillator.frequency.setValueAtTime(783.99, audioContext.currentTime + 0.2); // G5
        } else {
            // Error sound (minor chord)
            oscillator.frequency.setValueAtTime(440, audioContext.currentTime); // A4
            oscillator.frequency.setValueAtTime(523.25, audioContext.currentTime + 0.1); // C5
        }
        
        gainNode.gain.setValueAtTime(0.1, audioContext.currentTime);
        gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.3);
        
        oscillator.start(audioContext.currentTime);
        oscillator.stop(audioContext.currentTime + 0.3);
    } catch (e) {
        // Fallback - no sound if Web Audio API not supported
    }
}

function showToast(message, type = 'success', duration = 3000) {
    const container = document.getElementById('toast-container');
    
    // Play notification sound
    playNotificationSound(type);
    
    // Create toast element
    const toast = document.createElement('div');
    const toastId = 'toast-' + Date.now();
    toast.id = toastId;
    toast.className = `toast bg-white shadow-xl rounded-xl pointer-events-auto ring-1 ring-black ring-opacity-5 overflow-hidden toast-${type}`;
    
    const bgColor = type === 'success' ? 'bg-green-500' : 'bg-red-500';
    const iconBgColor = type === 'success' ? 'bg-green-100' : 'bg-red-100';
    const iconColor = type === 'success' ? 'text-green-600' : 'text-red-600';
    const progressColor = type === 'success' ? 'bg-green-500' : 'bg-red-500';
    
    const icon = type === 'success' 
        ? `<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
               <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
           </svg>`
        : `<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
               <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.732-.833-2.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
           </svg>`;
    
    toast.innerHTML = `
        <div class="p-4">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <div class="${iconBgColor} rounded-full p-2">
                        <div class="${iconColor} pulse-success">
                            ${icon}
                        </div>
                    </div>
                </div>
                <div class="ml-3 w-0 flex-1">
                    <p class="text-sm font-medium text-gray-900">${message}</p>
                    <div class="mt-3 flex justify-between items-center">
                        <div class="text-xs text-gray-500">Auto-dismiss in ${Math.ceil(duration/1000)}s</div>
                        <button type="button" class="toast-close text-sm font-medium ${iconColor} hover:opacity-75 transition-opacity focus:outline-none" onclick="closeToast('${toastId}')">
                            Dismiss
                        </button>
                    </div>
                </div>
                <div class="ml-4 flex-shrink-0 flex">
                    <button type="button" class="toast-close text-gray-400 hover:text-gray-600 transition-colors focus:outline-none" onclick="closeToast('${toastId}')">
                        <span class="sr-only">Close</span>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Progress bar -->
        <div class="w-full bg-gray-200 h-1">
            <div class="${progressColor} h-1 progress-bar" style="width: 100%; animation: progress-shrink ${duration}ms linear;"></div>
        </div>
    `;
    
    // Add to container
    container.appendChild(toast);
    
    // Trigger show animation
    setTimeout(() => toast.classList.add('show'), 100);
    
    // Auto hide after duration
    const timeoutId = setTimeout(() => {
        closeToast(toastId);
    }, duration);
    
    // Store timeout ID for potential cancellation
    toast.dataset.timeoutId = timeoutId;
    
    // Pause timer on hover
    toast.addEventListener('mouseenter', () => {
        const progressBar = toast.querySelector('.progress-bar');
        if (progressBar) {
            progressBar.style.animationPlayState = 'paused';
        }
        clearTimeout(timeoutId);
    });
    
    // Resume timer on mouse leave
    toast.addEventListener('mouseleave', () => {
        const progressBar = toast.querySelector('.progress-bar');
        if (progressBar) {
            progressBar.style.animationPlayState = 'running';
        }
        const remainingTime = duration * (parseInt(progressBar.style.width) / 100);
        const newTimeoutId = setTimeout(() => closeToast(toastId), remainingTime);
        toast.dataset.timeoutId = newTimeoutId;
    });
}

function closeToast(toastId) {
    const toast = document.getElementById(toastId);
    if (!toast) return;
    
    // Clear timeout
    clearTimeout(toast.dataset.timeoutId);
    
    toast.classList.add('hide');
    
    setTimeout(() => {
        if (toast.parentNode) {
            toast.parentNode.removeChild(toast);
        }
    }, 300);
}

// Auto-show messages from PHP session
document.addEventListener('DOMContentLoaded', function() {
    <?php if (isset($_SESSION['success'])): ?>
        showToast('<?= addslashes($_SESSION['success']) ?>', 'success', 3000);
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['error'])): ?>
        showToast('<?= addslashes($_SESSION['error']) ?>', 'error', 4000);
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>
});
</script>