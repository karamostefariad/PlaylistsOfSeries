riot.compile().then(() => {
  riot.mount('search-box');
  riot.mount('genre-filter');
  riot.mount('reset-button');
  riot.mount('tvshow-list');
  console.log("Application initialisée.");
});