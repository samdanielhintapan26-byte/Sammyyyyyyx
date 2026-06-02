import './bootstrap';

// Sidebar toggle for dashboard
document.addEventListener('DOMContentLoaded', function () {
	try {
		const toggle = document.querySelector('.toggle-sidebar');
		const root = document.documentElement;
		const key = 'Sammy.sidebar.collapsed';
		// apply saved state
		if (localStorage.getItem(key) === '1') {
			root.classList.add('sidebar-collapsed');
		}
		if (toggle) {
			toggle.addEventListener('click', function () {
				root.classList.toggle('sidebar-collapsed');
				const collapsed = root.classList.contains('sidebar-collapsed');
				localStorage.setItem(key, collapsed ? '1' : '0');
			});
		}
	} catch (e) {
		// ignore
	}
});
