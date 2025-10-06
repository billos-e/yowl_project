document.addEventListener('DOMContentLoaded', () => {
    const loginForm = document.getElementById('login-form');
    const postForm = document.getElementById('post-form');
    const logoutBtn = document.getElementById('logout-btn');
    // let token = null;

    // Vérifier si l'utilisateur est déjà connecté
    
    const token = localStorage.getItem('token');
    // chrome.storage.local.get(['token']).then((result) => {
        if (token) {
            loginForm.style.display = 'none';
            postForm.style.display = 'block';
        } else {
            loginForm.style.display = 'block';
            postForm.style.display = 'none';
        }
    // });

    // ... le reste du code pour les formulaires

    loginForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;
        
        try {
            const response = await fetch('http://127.0.0.1:8001/api/login', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ 
                "email": email, 
                "password": password
             })
            });

            if (response.ok) {
            const data = await response.json();
            console.log(data);
            
            // Stocker le token dans le local storage de l'extension

            // chrome.storage.local.set({ "token": "toto" }).then(() => {
            //     console.log("Value is set");
            // });

            // token = data.token;
            localStorage.setItem("token", data.token)
            loginForm.style.display = 'none';
            document.getElementById('post-form').style.display = 'block';

            // await chrome.storage.local.set({ "token": data.token }).then(() => {
            //     // Mettre à jour l'interface
            //     loginForm.style.display = 'none';
            //     document.getElementById('post-form').style.display = 'block';
            // });
            } else {
            alert('Email ou mot de passe incorrect.');
            }
        } catch (error) {
            console.error('Erreur de connexion:', error);
            alert('Une erreur est survenue.');
        }
    });

    postForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const content = document.getElementById('post-content').value;
        const title = document.getElementById('post-title').value;

        chrome.tabs.query({active: true, currentWindow: true}, function(tabs) {
            let currentUrl = tabs[0].url;
            console.log("L'URL de la page active est :", currentUrl);

            const token = localStorage.getItem('token');
            console.log(content);

            if (token) {
                try {
                    /* const response = await */ fetch('http://127.0.0.1:8001/api/avis', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Access-Control-Allow-Credentials': true,
                            'Access-Control-Allow-Origin': '*',
                            'Authorization': `Bearer ${token}`
                        },
                        body: {
                            "title": title,
                            "content": content,
                            "site_url": currentUrl
                        }
                    }).then(response => {

                        if (response.ok) {
                            alert('Post publié avec succès !');
                            window.close(); // Ferme le popup après la publication
                        } else {
                            alert('Erreur lors de la publication.');
                        }
                    })

                } catch (error) {
                    console.error('Erreur de publication:', error);
                    alert('Une erreur est survenue.');
                }
            }
        });

        // chrome.storage.local.get(['token'], async (result) => {
            
        // });
    });

    logoutBtn.addEventListener('click', () => {

        localStorage.removeItem('token');
        // chrome.storage.local.remove('token', () => {
            // Mettre à jour l'interface
            document.getElementById('login-form').style.display = 'block';
            document.getElementById('post-form').style.display = 'none';
        // });
    });

});