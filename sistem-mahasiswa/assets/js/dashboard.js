/**
 * Dashboard JavaScript
 * Animasi dan interaksi untuk dashboard
 */

document.addEventListener('DOMContentLoaded', function() {
    // Animate chart bars on load
    animateChartBars();
    
    // Animate statistics numbers
    animateStatistics();
});

/**
 * Animate chart bars
 */
function animateChartBars() {
    const bars = document.querySelectorAll('.chart-bar');
    
    bars.forEach((bar, index) => {
        const finalHeight = bar.style.height;
        bar.style.height = '0px';
        
        setTimeout(() => {
            bar.style.transition = 'height 0.6s ease-out';
            bar.style.height = finalHeight;
        }, index * 100);
    });
}

/**
 * Animate statistics numbers
 */
function animateStatistics() {
    const statValues = document.querySelectorAll('.stat-value');
    
    statValues.forEach(stat => {
        const finalValue = stat.textContent.replace(/[^\d.]/g, '');
        
        if (!isNaN(finalValue) && finalValue > 0) {
            let currentValue = 0;
            const increment = Math.ceil(finalValue / 20);
            
            const interval = setInterval(() => {
                currentValue += increment;
                
                if (currentValue >= finalValue) {
                    currentValue = finalValue;
                    clearInterval(interval);
                }
                
                stat.textContent = currentValue.toLocaleString('id-ID');
            }, 30);
        }
    });
}

/**
 * Refresh dashboard data
 */
function refreshDashboard() {
    location.reload();
}

/**
 * Export dashboard as image
 */
function exportDashboard() {
    const element = document.querySelector('.dashboard');
    
    if (typeof html2pdf === 'undefined') {
        alert('Library html2pdf belum dimuat. Silahkan refresh halaman.');
        return;
    }
    
    const opt = {
        margin: 10,
        filename: 'dashboard-' + new Date().getTime() + '.pdf',
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2 },
        jsPDF: { orientation: 'portrait', unit: 'mm', format: 'a4' }
    };
    
    html2pdf().set(opt).from(element).save();
}