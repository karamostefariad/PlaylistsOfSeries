<search-box>
    <input type="text" placeholder="Rechercher une série..." onkeyup="{search}">
    
    <script>
        this.search = function(e) {
            if (e.key === 'Enter' || e.keyCode === 13) {
                const keyword = e.target.value;
                fetch(`/tvshows/search/${keyword}`)
                    .then(res => res.json())
                    .then(data => {
                        const event = new CustomEvent('search-results', { detail: data });
                        window.dispatchEvent(event);
                    });
            }
        }
    </script>
</search-box>