riot.compile().then(() => {
    riot.mount('*');
    
    // Gestion des playlists côté client
    if (!localStorage.getItem('playlists')) {
        localStorage.setItem('playlists', JSON.stringify([]));
    }
});

