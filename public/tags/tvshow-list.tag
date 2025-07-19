<tvshow-list>
    <div each="{show in shows}">
        <h3>{show.title}</h3>
        <img if="{show.poster_url}" src="{show.poster_url}" width="200">
        <p>{show.description}</p>
        <div each="{genre in show.genres}">
            <span class="genre">{genre.name}</span>
        </div>
    </div>

    <script>
        this.shows = [];

        // Charger les séries et leurs genres
        this.loadShows = function() {
            fetch('/api/tvshows')
                .then(res => res.json())
                .then(shows => {
                    // Charger les genres pour chaque série
                    Promise.all(shows.map(show => {
                        return fetch(`/api/tvshows/${show.id}/genres`)
                            .then(res => res.json())
                            .then(genres => {
                                show.genres = genres;
                                return show;
                            });
                    })).then(completeShows => {
                        this.shows = completeShows;
                        this.update();
                    });
                });
        }

        // Au montage du composant
        this.onMount = function() {
            this.loadShows();
        }
    </script>
</tvshow-list>