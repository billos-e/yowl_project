document.addEventListener('DOMContentLoaded', () => {
    const loginForm = document.getElementById('login-form');
    const postForm = document.getElementById('post-form');
    const logoutBtn = document.getElementById('logout-btn');
    
    const token = localStorage.getItem('token');
    if (token) {
        loginForm.style.display = 'none';
        postForm.style.display = 'block';
    } else {
        loginForm.style.display = 'block';
        postForm.style.display = 'none';
    }

    loginForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;
        
        try {
            const response = await fetch('http://127.0.0.1:8000/api/login', {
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
                
                localStorage.setItem("token", data.token)
                loginForm.style.display = 'none';
                document.getElementById('post-form').style.display = 'block';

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

            const token = localStorage.getItem('token');

            if (token) {
                try {
                    /* const response = await */ 
                    fetch('http://127.0.0.1:8000/api/avis', {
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
                    }).then(response => {

                        console.log(response);
                        
                        if (response.ok) {
                            alert('Post publié avec succès !');
                            // window.close(); // Ferme le popup après la publication
                            return response.json()
                        } else {
                            alert('Erreur lors de la publication.');
                        }
                    }).then(result => {
                        console.log(result);
                        
                    })

                } catch (error) {
                    console.error('Erreur de publication:', error);
                    alert('Une erreur est survenue.');
                }
            }
        });

    });

    logoutBtn.addEventListener('click', () => {

        localStorage.removeItem('token');
        
        document.getElementById('login-form').style.display = 'block';
        document.getElementById('post-form').style.display = 'none';
    });

});