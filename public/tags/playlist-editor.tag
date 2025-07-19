<playlist-editor>
    <h2>Playlist Actuelle</h2>
    <div if="{playlist.length > 0}">
        <div each="{item in playlist}" class="playlist-item">
            <h3>{item.title}</h3>
            <button onclick="{parent.removeFromPlaylist}">Supprimer</button>
        </div>
        <button onclick="{savePlaylist}">Enregistrer la playlist</button>
        <button onclick="{generateRandom}">Générer aléatoire</button>
        <button onclick="{duplicatePlaylist}">Dupliquer</button>
    </div>
    <p if="{playlist.length === 0}">Votre playlist est vide</p>

    <script>
        this.playlist = [];
        
        // Écouteur pour ajouter des séries
        window.addEventListener('add-to-playlist', (e) => {
            this.playlist.push(e.detail);
            this.update();
        });
        
        // Supprimer de la playlist
        this.removeFromPlaylist = function(e) {
            this.playlist.splice(e.item.index, 1);
            this.update();
        }
        
        // Enregistrer la playlist
        this.savePlaylist = function() {
            const playlists = JSON.parse(localStorage.getItem('playlists'));
            playlists.push({
                name: `Playlist ${new Date().toLocaleString()}`,
                items: this.playlist
            });
            localStorage.setItem('playlists', JSON.stringify(playlists));
            alert('Playlist enregistrée!');
        }
        
        // Générer une playlist aléatoire
        this.generateRandom = function() {
            fetch('/tvshows')
                .then(res => res.json())
                .then(shows => {
                    const randomShows = [];
                    const count = Math.min(5, shows.length);
                    
                    while (randomShows.length < count) {
                        const randomIndex = Math.floor(Math.random() * shows.length);
                        if (!randomShows.includes(shows[randomIndex])) {
                            randomShows.push(shows[randomIndex]);
                        }
                    }
                    
                    this.playlist = randomShows;
                    this.update();
                });
        }
        
        // Dupliquer la playlist
        this.duplicatePlaylist = function() {
            this.playlist = [...this.playlist, ...this.playlist];
            this.update();
        }
    </script>
</playlist-editor>