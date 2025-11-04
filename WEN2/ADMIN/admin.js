document.addEventListener('DOMContentLoaded', () => {

    const sidebar = document.getElementById('sidebar');
    const sections = ['dashboard', 'patients', 'doctors', 'appointments', 'chat'];
    const profileMenu = document.getElementById('profileMenu'); 
    const profileDropdown = document.getElementById('profileDropdown'); 

    const addDoctorModal = document.getElementById('addDoctorModal');
    const closeDoctorModal = document.getElementById('closeDoctorModal');
    const addDoctorForm = document.getElementById('addDoctorForm');
    const submitDoctorFormBtn = document.getElementById('submitDoctorFormBtn'); 
    function switchSection(targetSectionId) {
        document.querySelectorAll('.card[id$="Section"]').forEach(section => {
            section.style.display = 'none';
        });
        document.querySelectorAll('.side-item').forEach(i => i.classList.remove('active'));
        const targetSection = document.getElementById(targetSectionId + 'Section');
        if (targetSection) {
            targetSection.style.display = 'block';
        }
        const activeItem = document.querySelector(`.side-item[data-section="${targetSectionId}"]`);
        if (activeItem) {
            activeItem.classList.add('active');
        }
    }
    sidebar.addEventListener('click', (e) => {
        const item = e.target.closest('.side-item');
        if (item && item.tagName === 'DIV' && item.hasAttribute('data-section')) {
            const targetSection = item.getAttribute('data-section');
            switchSection(targetSection);
        }
    });
    const urlParams = new URLSearchParams(window.location.search);
    const sectionParam = urlParams.get('section');
    switchSection(sectionParam || 'dashboard');
    if (profileMenu && profileDropdown) {
        profileMenu.addEventListener('click', (e) => {
            e.stopPropagation();
            profileDropdown.classList.toggle('show');
            const caret = profileMenu.querySelector('.caret');
            if (caret) {
                caret.style.transform = profileDropdown.classList.contains('show') ? 'rotate(180deg)' : 'rotate(0deg)';
            }
            document.querySelectorAll('.dropdown-menu.show').forEach(menu => menu.classList.remove('show'));
        });
    }
    window.toggleDropdown = function(button) {
        const parentDropdown = button.closest('.action-dropdown');
        const dropdownMenu = parentDropdown.querySelector('.dropdown-menu');
        document.querySelectorAll('.dropdown-menu').forEach(menu => {
            if (menu !== dropdownMenu) {
                menu.classList.remove('show');
            }
        });
        profileDropdown?.classList.remove('show');
        profileMenu.querySelector('.caret').style.transform = 'rotate(0deg)';

        dropdownMenu.classList.toggle('show');
    };
    document.addEventListener('click', (e) => {
        if (!e.target.closest('.action-dropdown')) {
            document.querySelectorAll('.dropdown-menu').forEach(menu => menu.classList.remove('show'));
        }
        if (!e.target.closest('.profile')) {
            profileDropdown?.classList.remove('show');
            profileMenu.querySelector('.caret').style.transform = 'rotate(0deg)';
        }
    });
    const addDoctorLink = document.querySelector('#profileDropdown a[href="add_doctor.php"]');

    if (addDoctorLink && addDoctorModal && closeDoctorModal) {
        addDoctorLink.addEventListener('click', (e) => {
            e.preventDefault();
            profileDropdown.classList.remove('show');
            addDoctorModal.style.display = 'flex';
        });

        closeDoctorModal.addEventListener('click', () => {
            addDoctorModal.style.display = 'none';
            addDoctorForm.reset();
        });

        addDoctorModal.addEventListener('click', (e) => {
            if (e.target === addDoctorModal) {
                addDoctorModal.style.display = 'none';
                addDoctorForm.reset();
            }
        });
    }
    if (submitDoctorFormBtn) {
        submitDoctorFormBtn.addEventListener('click', function (e) {
            e.preventDefault(); 
            
            if (!addDoctorForm.checkValidity()) {
                addDoctorForm.reportValidity();
                return;
            }

            const fullname = document.getElementById('docFullname').value;
            const specialty = document.getElementById('docSpecialty').value;

            alert(`HTML Test Success!\nDoctor: ${fullname}\nSpecialty: ${specialty}\n\nModal will now close. Ready for PHP/AJAX integration!`);
        
            addDoctorModal.style.display = 'none';
            addDoctorForm.reset();
        });
    }
    window.editDoctor = function(doctorId) {
        console.log('Editing Doctor ID:', doctorId);
        alert(`Simulating Edit for Doctor ID: ${doctorId}. (Requires Edit Doctor Modal/API)`);
    };

    window.removeDoctor = function(doctorId) {
        if (confirm(`Are you sure you want to remove Doctor ID: ${doctorId}? This action is permanent.`)) {
            console.log('Removing Doctor ID:', doctorId);
            alert(`Simulating Removal for Doctor ID: ${doctorId}. (Requires AJAX/PHP delete script)`);
            
            const rowToRemove = document.querySelector(`#doctorsTable tr[data-id="${doctorId}"]`);
            if(rowToRemove) {
                rowToRemove.remove();
            }
        }
    };
    
    window.viewPatient = function(id) {
        alert(`Viewing records for Patient ID: ${id}. (Needs dedicated backend page/modal)`);
    }
    window.removeUser = function(id, role) {
        if (confirm(`Are you sure you want to remove the ${role} with ID ${id}? This action cannot be undone.`)) {
            alert(`User ${id} deletion initiated (Simulated).`);
        }
    }
    window.updateAppointmentStatus = function(id, status) {
        alert(`Appointment ${id} status changed to ${status} (Simulated).`);
    }
});