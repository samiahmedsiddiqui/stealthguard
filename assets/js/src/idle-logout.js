(function () {
	const maxIdle = parseInt(StealthGuardSettings.logout_idle_users);
	let idleTime = 0;

	function logoutUser() {
		window.location.href = StealthGuardSettings.logout_url;
	}

	// Increment idle time every 20 seconds
	setInterval(function () {
		idleTime += 20;
		if (idleTime >= maxIdle) {
			logoutUser();
		}
	}, 20000);

	// Reset idle time on user activity
	const resetEvents = ['mousemove', 'keypress', 'scroll', 'click'];
	resetEvents.forEach((event) => {
		document.addEventListener(event, () => {
			idleTime = 0;
		});
	});
})();
