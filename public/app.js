riot.compile().then(() => {
  riot.mount('search-box');
  riot.mount('genre-filter');
  riot.mount('reset-button');
  riot.mount('tvshow-list');
  riot.mount('playlist-manager');
  riot.mount('playlist-viewer');
  console.log("Application initialisée.");
});