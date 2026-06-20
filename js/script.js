// dittsign/js

// storage
function getUsersFromStorage() {
    var users = localStorage.getItem('dittsign_users');
    if (!users) {
        return [];
    }
    try {
        return JSON.parse(users);
    } catch (e) {
        return [];
    }
}

function saveUsersToStorage(users) {
    localStorage.setItem('dittsign_users', JSON.stringify(users));
}

function escapeHTML(str) {
    if (!str) return '';
    return str.replace(/[&<>'"]/g, function(tag) {
        return {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            "'": '&#39;',
            '"': '&quot;'
        }[tag] || tag;
    });
}

// tabel/render
function renderTable() {
    var users = getUsersFromStorage();
    var tabelBody = document.getElementById('bodyTabel');
    var pesanKosong = document.getElementById('pesanKosong');
    var tabelUser = document.getElementById('tabelUser');

    if (!tabelBody) return; // validasi

    tabelBody.innerHTML = '';

    if (users.length === 0) {
        if (pesanKosong) pesanKosong.style.display = 'block';
        if (tabelUser) tabelUser.style.display = 'none';
        return;
    }

    if (pesanKosong) pesanKosong.style.display = 'none';
    if (tabelUser) tabelUser.style.display = 'table';

    users.forEach(function (user, index) {
        var barisBaru = document.createElement('tr');
        barisBaru.innerHTML =
            '<td>' + (index + 1) + '</td>' +
            '<td>' + escapeHTML(user.nama) + '</td>' +
            '<td>' + escapeHTML(user.email) + '</td>' +
            '<td>' + escapeHTML(user.username) + '</td>';
        tabelBody.appendChild(barisBaru);
    });
}

// register
function tambahData() {
    var nama = document.getElementById('nama').value.trim();
    var email = document.getElementById('email').value.trim();
    var username = document.getElementById('username').value.trim();
    var password = document.getElementById('password').value;

    if (!nama || !email || !username || !password) {
        alert("Semua field wajib diisi!");
        return false;
    }

    var users = getUsersFromStorage();

    // unik
    var usernameExists = users.some(function (u) {
        return u.username.toLowerCase() === username.toLowerCase();
    }) || username.toLowerCase() === 'admin';

    if (usernameExists) {
        alert("Username ini sudah terdaftar. Silakan gunakan username lain!");
        return false;
    }

    // simpan
    users.push({
        nama: nama,
        email: email,
        username: username,
        password: password
    });

    saveUsersToStorage(users);
    renderTable();

    // reset
    document.getElementById('formRegister').reset();

    // modal
    var modal = new bootstrap.Modal(document.getElementById('modalSukses'));
    modal.show();

    return false;
}

// hapus
function hapusUser(index) {
    if (confirm("Apakah Anda yakin ingin menghapus pendaftar ini?")) {
        var users = getUsersFromStorage();
        users.splice(index, 1);
        saveUsersToStorage(users);
        renderTable();
    }
}

// login
function prosesLogin() {
    var username = document.getElementById('loginUsername').value.trim();
    var password = document.getElementById('loginPassword').value;
    var pesanLogin = document.getElementById('pesanLogin');
    var loginDisplayName = document.getElementById('loginDisplayName');

    if (!pesanLogin) return true;

    var adminUsername = 'admin';
    var adminPassword = '12345';

    var users = getUsersFromStorage();

    // admin
    if (username.toLowerCase() === adminUsername && password === adminPassword) {
        pesanLogin.style.display = 'block';
        pesanLogin.className = 'alert alert-success mb-3';
        pesanLogin.innerHTML = '<i class="fas fa-check-circle me-1"></i> Login berhasil! Mengalihkan...';
        if (loginDisplayName) loginDisplayName.value = 'Admin';
        return true;
    }

    // user
    var foundUser = users.find(function (u) {
        return u.username.toLowerCase() === username.toLowerCase() && u.password === password;
    });

    if (foundUser) {
        pesanLogin.style.display = 'block';
        pesanLogin.className = 'alert alert-success mb-3';
        pesanLogin.innerHTML = '<i class="fas fa-check-circle me-1"></i> Login berhasil! Mengalihkan...';
        if (loginDisplayName) loginDisplayName.value = foundUser.nama;
        return true;
    }

    // gagal
    pesanLogin.style.display = 'block';
    pesanLogin.className = 'alert alert-danger mb-3';

    var usernameExists = users.some(function (u) {
        return u.username.toLowerCase() === username.toLowerCase();
    }) || username.toLowerCase() === adminUsername;

    if (!usernameExists) {
        pesanLogin.innerHTML = '<i class="fas fa-times-circle me-1"></i> Username tidak terdaftar!';
    } else {
        pesanLogin.innerHTML = '<i class="fas fa-times-circle me-1"></i> Password salah!';
    }

    return false;
}

// init
document.addEventListener('DOMContentLoaded', function() {
    renderTable();
});


// scroll/animasi

// cek/posisi
function animasiScroll() {
    var elements = document.querySelectorAll('.fade-in');

    for (var i = 0; i < elements.length; i++) {
        var element = elements[i];
        var posisi = element.getBoundingClientRect().top;
        var tinggiLayar = window.innerHeight;

        // cek/tinggi
        if (posisi < tinggiLayar - 100) {
            // show
            element.classList.add('show');
        }
    }
}

// event/scroll
window.addEventListener('scroll', animasiScroll);

// event/load
window.addEventListener('load', animasiScroll);


// scroll/halus

document.addEventListener('DOMContentLoaded', function () {
    // link
    var links = document.querySelectorAll('a[href*="#"]');

    for (var i = 0; i < links.length; i++) {
        links[i].addEventListener('click', function (e) {
            var targetHref = this.getAttribute('href');

            if (targetHref.includes('#')) {
                var hash = targetHref.split('#')[1];
                var target = document.getElementById(hash);

                if (target && (targetHref.startsWith('#') || targetHref.includes(window.location.pathname.split('/').pop()))) {
                    e.preventDefault();
                    // smooth
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }
        });
    }
});
