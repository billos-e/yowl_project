document.addEventListener('DOMContentLoaded', () => {
    const loginForm = document.getElementById('login-form');
    const postForm = document.getElementById('post-form');
    const logoutBtn = document.getElementById('logout-btn');
    const url = 'https://yowl-main-bd0avx.laravel.cloud/api';
    
    const token = localStorage.getItem('token');
    if (token) {
        loginForm.style.display = 'none';
        logoutBtn.style.display = 'block';
        postForm.style.display = 'block';
    } else {
        loginForm.style.display = 'block';
        logoutBtn.style.display = 'none';
        postForm.style.display = 'none';
    }

    loginForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;
        
        try {
            const response = await fetch(`${url}/login`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ 
                    "email": email, 
                    "password": password
                })
            });

            const data = await response.json();
            if (response.ok) {
                
                localStorage.setItem("token", data.token)
                console.log(data.message);

                loginForm.style.display = 'none';
                logoutBtn.style.display = 'block';
                postForm.style.display = 'block';

                console.log(`Utilisateur ${data.user.username} est dans la place !!`);
                

            } else {
                console.log(`serveur: ${data.message}`);
                            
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

            const token = localStorage.getItem('token');
            console.log("C'est parti !!");
            
            if (token) {
                try {
                    /* const response = await */ 
                    fetch(`${url}/avis`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'Access-Control-Allow-Credentials': true,
                            'Access-Control-Allow-Origin': '*',
                            'Authorization': `Bearer ${token}`
                        },
                        body: JSON.stringify({
                            "title": title,
                            "content": content,
                            "site_url": currentUrl
                        })
                    }).then(async response => {
                        
                        if (response.ok) {
                            alert('Post publié avec succès !');
                            console.log('post créé');
                            // window.close(); // Ferme le popup après la publication
                        
                        } else {
                            const data = await response.json()
                            console.log(`serveur: ${data.message}`);
                            
                            alert('Erreur lors de la publication.');
                        }

                    })

                } catch (error) {
                    console.error('Erreur de publication:', error);
                    alert('Une erreur est survenue.');
                }
            }
        });

    });

    logoutBtn.addEventListener('click', async (e) => {
        e.preventDefault();
        // envoyer requete
        try {
            const response = await fetch(`${url}/logout`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'Access-Control-Allow-Credentials': true,
                    'Access-Control-Allow-Origin': '*',
                    'Authorization': `Bearer ${token}`
                }
            });

            if (response.ok) {
                localStorage.removeItem('token');

                loginForm.style.display = 'block';
                postForm.style.display = 'none';
                logoutBtn.style.display = 'none';

                console.log('Il nous a laissé');
                
            } else {
                
                alert('Echec lors de la deconnexion.');
            }
            
            const data = await response.json()
            console.log(`serveur: ${data.message}`);

        } catch (error) {
            console.error('Erreur de connexion:', error);
            alert('Echec lors de la deconnexion.');
        }
        
    });

});