<genre-filter>
    <select onchange="{filterByGenre}">
        <option value="">Tous les genres</option>
        <option each="{genre in genres}" value="{genre.id}">{genre.name}</option>
    </select>
    
    <script>
        this.genres = [];
        
        // Charger les genres au montage
        this.onMount = function() {
            fetch('/genres')
                .then(res => res.json())
                .then(data => {
                    this.genres = data;
                    this.update();
                });
        }
        
        // Filtrer par genre
        this.filterByGenre = function(e) {
            const genreId = e.target.value;
            const event = new CustomEvent('filter-by-genre', { detail: genreId });
            window.dispatchEvent(event);
        }
    </script>
</genre-filter>