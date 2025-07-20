// Dans public/app.js

// On appelle riot.compile() SANS ARGUMENT.
// Cela lui dit de chercher les balises <script type="riot"> dans la page
// et de les compiler.
// La fonction renvoie une "Promesse" qui se résout quand tout est prêt.
riot.compile().then(() => {

    // Ce code ne s'exécute QUE LORSQUE la compilation est terminée.
    // Maintenant, on peut monter notre composant en toute sécurité.
    riot.mount('app-principale');
  
    console.log("Application initialisée avec succès !");
  });