document.addEventListener("DOMContentLoaded", function () {
    // Hide main2 and main3 initially
    var main2 = document.getElementById("main2");
    main2.style.display = "none";

    var main3 = document.getElementById("main3");
    main3.style.display = "none";

	var main4 = document.getElementById("main4");
    main4.style.display = "none";

	var main5 = document.getElementById("main5");
    main5.style.display = "none";

	var main6 = document.getElementById("main6");
    main6.style.display = "none";


var savedMode = sessionStorage.getItem("mode");

   
    if (savedMode) {
        toggleMainSections(savedMode);
    }
});

function toggleMainSections(sectionId) {
    var main1 = document.getElementById("main1");
    var main2 = document.getElementById("main2");
    var main3 = document.getElementById("main3");
	var main4 = document.getElementById("main4");
	var main5 = document.getElementById("main5");
	var main6 = document.getElementById("main6");
	


    if (sectionId === "main1" && main1.style.display !== "block") {
        main1.style.display = "block";
        main2.style.display = "none";
        main3.style.display = "none";
		main4.style.display = "none";
		main5.style.display = "none";
		main6.style.display = "none";
		
    } 

	
	else if (sectionId === "main2" && main2.style.display !== "block") {
        main1.style.display = "none";
        main2.style.display = "block";
        main3.style.display = "none";
		main4.style.display = "none";
		main5.style.display = "none";
		main6.style.display = "none";
		
    } else if (sectionId === "main3" && main3.style.display !== "block") {
        main1.style.display = "none";
        main2.style.display = "none";
        main3.style.display = "block";
		main4.style.display = "none";
		main5.style.display = "none";
		main6.style.display = "none";
		
	}
	else if (sectionId === "main4" && main4.style.display !== "block") {
			main1.style.display = "none";
			main2.style.display = "none";
			main3.style.display = "none";
			main4.style.display = "block";
			main5.style.display = "none";
			main6.style.display = "none";
			
		}
	else if (sectionId === "main5" && main5.style.display !== "block") {
			main1.style.display = "none";
			main2.style.display = "none";
			main3.style.display = "none";
			main4.style.display = "none";
			main5.style.display = "block";
			main6.style.display = "none";
			
		}
	else if (sectionId === "main6" && main6.style.display !== "block") {
			main1.style.display = "none";
			main2.style.display = "none";
			main3.style.display = "none";
			main4.style.display = "none";
			main5.style.display = "none";
			main6.style.display = "block";
			
		}
		
		

	 else {
        // If the clicked section is already displayed, switch to main1
        main1.style.display = "block";
        main2.style.display = "none";
        main3.style.display = "none";
		main4.style.display = "none";
		main5.style.display = "none";
		main6.style.display = "none";
		main7.style.display = "none";
    }
	sessionStorage.setItem("mode", sectionId);
}

// SIDEBAR DROPDOWN
const allDropdown = document.querySelectorAll('#sidebar .side-dropdown');
const sidebar = document.getElementById('sidebar');

allDropdown.forEach(item=> {
	const a = item.parentElement.querySelector('a:first-child');
	a.addEventListener('click', function (e) {
		e.preventDefault();

		if(!this.classList.contains('active')) {
			allDropdown.forEach(i=> {
				const aLink = i.parentElement.querySelector('a:first-child');

				aLink.classList.remove('active');
				i.classList.remove('show');
			})
		}

		this.classList.toggle('active');
		item.classList.toggle('show');
	})
})





// SIDEBAR COLLAPSE
const toggleSidebar = document.querySelector('nav .toggle-sidebar');
const allSideDivider = document.querySelectorAll('#sidebar .divider');

if(sidebar.classList.contains('hide')) {
	allSideDivider.forEach(item=> {
		item.textContent = '-'
	})
	allDropdown.forEach(item=> {
		const a = item.parentElement.querySelector('a:first-child');
		a.classList.remove('active');
		item.classList.remove('show');
	})
} else {
	allSideDivider.forEach(item=> {
		item.textContent = item.dataset.text;
	})
}

toggleSidebar.addEventListener('click', function () {
	sidebar.classList.toggle('hide');

	if(sidebar.classList.contains('hide')) {
		allSideDivider.forEach(item=> {
			item.textContent = '-'
		})

		allDropdown.forEach(item=> {
			const a = item.parentElement.querySelector('a:first-child');
			a.classList.remove('active');
			item.classList.remove('show');
		})
	} else {
		allSideDivider.forEach(item=> {
			item.textContent = item.dataset.text;
		})
	}
})




sidebar.addEventListener('mouseleave', function () {
	if(this.classList.contains('hide')) {
		allDropdown.forEach(item=> {
			const a = item.parentElement.querySelector('a:first-child');
			a.classList.remove('active');
			item.classList.remove('show');
		})
		allSideDivider.forEach(item=> {
			item.textContent = '-'
		})
	}
})



sidebar.addEventListener('mouseenter', function () {
	if(this.classList.contains('hide')) {
		allDropdown.forEach(item=> {
			const a = item.parentElement.querySelector('a:first-child');
			a.classList.remove('active');
			item.classList.remove('show');
		})
		allSideDivider.forEach(item=> {
			item.textContent = item.dataset.text;
		})
	}
})




// PROFILE DROPDOWN
const profile = document.querySelector('nav .profile');
const imgProfile = profile.querySelector('img');
const dropdownProfile = profile.querySelector('.profile-link');

imgProfile.addEventListener('click', function () {
	dropdownProfile.classList.toggle('show');
})




// MENU
const allMenu = document.querySelectorAll('main .content-data .head .menu');

allMenu.forEach(item=> {
	const icon = item.querySelector('.icon');
	const menuLink = item.querySelector('.menu-link');

	icon.addEventListener('click', function () {
		menuLink.classList.toggle('show');
	})
})



window.addEventListener('click', function (e) {
	if(e.target !== imgProfile) {
		if(e.target !== dropdownProfile) {
			if(dropdownProfile.classList.contains('show')) {
				dropdownProfile.classList.remove('show');
			}
		}
	}

	allMenu.forEach(item=> {
		const icon = item.querySelector('.icon');
		const menuLink = item.querySelector('.menu-link');

		if(e.target !== icon) {
			if(e.target !== menuLink) {
				if (menuLink.classList.contains('show')) {
					menuLink.classList.remove('show')
				}
			}
		}
	})
})





function community() {
    // Redirect to your PHP script
	
    window.location.href = '../Community/index.php';
}

function request_paper() {
    // Redirect to your PHP script
	
    window.location.href = '../Community/requestpaper.php';
}


function communityadmin() {
    
	
    window.location.href = '../Community/admin_dashboard.php';
}

function regu() {
	
	var reg = document.getElementById("rules_reg");

	
		reg.style.display = "block";
	
}










