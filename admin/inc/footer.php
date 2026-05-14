    </main>
</div>

<!-- Bootstrap 5 Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Sidebar Toggle for Mobile
document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.getElementById('sidebar');
    const header = document.getElementById('top-header');
    
    // Add mobile toggle button if needed
    if (window.innerWidth < 992) {
        const toggleBtn = document.createElement('button');
        toggleBtn.className = 'btn btn-dark btn-sm rounded-circle p-2 me-3';
        toggleBtn.innerHTML = '<i class="bi bi-list fs-5"></i>';
        toggleBtn.style.zIndex = '1001';
        header.querySelector('.col').prepend(toggleBtn);
        
        toggleBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            sidebar.classList.toggle('show');
        });

        document.addEventListener('click', (e) => {
            if (!sidebar.contains(e.target) && sidebar.classList.contains('show')) {
                sidebar.classList.remove('show');
            }
        });
    }
});
</script>

</body>
</html>
